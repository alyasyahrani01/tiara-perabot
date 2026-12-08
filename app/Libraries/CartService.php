<?php

namespace App\Libraries;

use App\Models\CartItemModel;
use App\Models\CartModel;

/**
 * Logika keranjang belanja.
 * - Pelanggan login : disimpan di tabel carts + cart_items
 * - Tamu            : disimpan di session 'guest_cart' [variant_id => jumlah]
 * Harga SELALU diambil dari tabel product_variants, tidak pernah dari input browser.
 */
class CartService
{
    public const MAX_QTY = 99;

    // ------------------------------------------------------------
    // MEMBACA KERANJANG
    // ------------------------------------------------------------

    /** Daftar barang di keranjang lengkap dengan data produk, paket, harga, dan stok. */
    public function items(): array
    {
        $quantities = $this->quantities();

        if ($quantities === []) {
            return [];
        }

        $rows = db_connect()->table('product_variants v')
            ->select('v.id AS variant_id, v.name AS variant_name, v.dimension, v.finishing, v.price, v.stock, '
                . 'p.id AS product_id, p.name AS product_name, p.slug, p.main_image')
            ->join('products p', 'p.id = v.product_id', 'inner')
            ->whereIn('v.id', array_keys($quantities))
            ->where('v.is_active', 1)
            ->where('p.is_active', 1)
            ->get()
            ->getResultArray();

        $byId = [];
        foreach ($rows as $row) {
            $byId[(int) $row['variant_id']] = $row;
        }

        $items = [];

        foreach ($quantities as $variantId => $qty) {
            if (! isset($byId[$variantId])) {
                continue; // varian/produk sudah nonaktif atau dihapus
            }

            $row   = $byId[$variantId];
            $stock = (int) $row['stock'];
            $out   = $stock < 1;
            $price = (float) $row['price'];

            $quantity = $out
                ? max(1, $qty)
                : max(1, min($qty, $stock, self::MAX_QTY));

            $items[] = [
                'variant_id'   => $variantId,
                'product_id'   => (int) $row['product_id'],
                'product_name' => $row['product_name'],
                'slug'         => $row['slug'],
                'main_image'   => $row['main_image'],
                'variant_name' => $row['variant_name'],
                'dimension'    => $row['dimension'],
                'finishing'    => $row['finishing'],
                'price'        => $price,
                'stock'        => $stock,
                'quantity'     => $quantity,
                'out_of_stock' => $out,
                'line_total'   => $out ? 0.0 : $price * $quantity,
            ];
        }

        return $items;
    }

    /** Ringkasan: jumlah barang, subtotal, ongkos kirim, total. */
    public function summary(?array $items = null): array
    {
        $items    = $items ?? $this->items();
        $count    = 0;
        $subtotal = 0.0;

        foreach ($items as $item) {
            if ($item['out_of_stock']) {
                continue;
            }

            $count    += $item['quantity'];
            $subtotal += $item['line_total'];
        }

        $shipping = $count > 0 ? (float) config('Site')->shippingCost : 0.0;

        return [
            'count'    => $count,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $subtotal + $shipping,
        ];
    }

    /** Total jumlah barang (untuk badge di navbar). */
    public function count(): int
    {
        return $this->summary()['count'];
    }

    // ------------------------------------------------------------
    // MENGUBAH KERANJANG
    // Semua method mengembalikan ['type' => success|warning|error|info, 'message' => '...']
    // ------------------------------------------------------------

    /** Menambah satu paket ke keranjang (+1). */
    public function add(int $variantId): array
    {
        $variant = $this->findVariant($variantId);

        if ($variant === null) {
            return $this->result('error', 'Paket produk tidak ditemukan atau sudah tidak tersedia.');
        }

        $stock = (int) $variant['stock'];

        if ($stock < 1) {
            return $this->result('error', 'Maaf, ' . $variant['product_name'] . ' (' . $variant['name'] . ') sedang habis.');
        }

        $limit   = min($stock, self::MAX_QTY);
        $current = $this->getQuantity($variantId);
        $target  = $current + 1;

        if ($target > $limit) {
            $this->setQuantity($variantId, $limit);

            return $this->result('warning', 'Jumlah dibatasi sesuai stok tersedia (' . $limit . ').');
        }

        $this->setQuantity($variantId, $target);

        return $this->result('success', $variant['product_name'] . ' (' . $variant['name'] . ') ditambahkan ke keranjang.');
    }

    /** Mengubah jumlah: $delta = +1 atau -1. */
    public function change(int $variantId, int $delta): array
    {
        $variant = $this->findVariant($variantId);
        $current = $this->getQuantity($variantId);

        if ($variant === null || $current < 1) {
            return $this->result('error', 'Barang tidak ditemukan di keranjang.');
        }

        $limit  = min((int) $variant['stock'], self::MAX_QTY);
        $target = $current + $delta;

        if ($target < 1) {
            return $this->result('info', 'Jumlah minimal 1. Gunakan tombol hapus untuk mengeluarkan barang.');
        }

        if ($limit < 1) {
            return $this->result('error', 'Maaf, stok barang ini habis. Silakan hapus dari keranjang.');
        }

        if ($target > $limit) {
            $this->setQuantity($variantId, $limit);

            return $this->result('warning', 'Jumlah maksimal sesuai stok tersedia (' . $limit . ').');
        }

        $this->setQuantity($variantId, $target);

        return $this->result('success', 'Jumlah barang diperbarui.');
    }

    /** Menghapus satu barang dari keranjang. */
    public function remove(int $variantId): array
    {
        $this->removeQuantity($variantId);

        return $this->result('info', 'Barang dihapus dari keranjang.');
    }

    /**
     * Menggabungkan keranjang tamu (session) ke keranjang pelanggan yang baru login.
     * Panggil SETELAH session login (logged_in & user_id) terisi.
     */
    public function mergeGuestIntoUser(): void
    {
        if ($this->userId() === null) {
            return;
        }

        $guest = session()->get('guest_cart');

        if (! is_array($guest) || $guest === []) {
            return;
        }

        foreach ($guest as $variantId => $qty) {
            $variantId = (int) $variantId;
            $variant   = $this->findVariant($variantId);

            if ($variant === null || (int) $variant['stock'] < 1) {
                continue;
            }

            $limit  = min((int) $variant['stock'], self::MAX_QTY);
            $target = min($this->getQuantity($variantId) + (int) $qty, $limit);

            $this->setQuantity($variantId, max(1, $target));
        }

        session()->remove('guest_cart');
    }

    // ------------------------------------------------------------
    // PENYIMPANAN INTERNAL
    // ------------------------------------------------------------

    private function userId(): ?int
    {
        return session()->get('logged_in') ? (int) session()->get('user_id') : null;
    }

    /** [variant_id => jumlah] sesuai urutan masuk ke keranjang. */
    private function quantities(): array
    {
        $userId = $this->userId();
        $map    = [];

        if ($userId !== null) {
            $rows = db_connect()->table('cart_items ci')
                ->select('ci.variant_id, ci.quantity')
                ->join('carts c', 'c.id = ci.cart_id', 'inner')
                ->where('c.user_id', $userId)
                ->orderBy('ci.id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $map[(int) $row['variant_id']] = (int) $row['quantity'];
            }

            return $map;
        }

        $guest = session()->get('guest_cart');

        if (is_array($guest)) {
            foreach ($guest as $variantId => $qty) {
                $map[(int) $variantId] = (int) $qty;
            }
        }

        return $map;
    }

    private function getQuantity(int $variantId): int
    {
        return $this->quantities()[$variantId] ?? 0;
    }

    private function setQuantity(int $variantId, int $quantity): void
    {
        $userId = $this->userId();

        if ($userId === null) {
            $guest = session()->get('guest_cart');
            $guest = is_array($guest) ? $guest : [];

            $guest[$variantId] = $quantity;
            session()->set('guest_cart', $guest);

            return;
        }

        $cartId = $this->getOrCreateCartId($userId);
        $items  = new CartItemModel();
        $row    = $items->where('cart_id', $cartId)->where('variant_id', $variantId)->first();

        if ($row !== null) {
            $items->update($row['id'], ['quantity' => $quantity]);

            return;
        }

        $items->insert([
            'cart_id'    => $cartId,
            'variant_id' => $variantId,
            'quantity'   => $quantity,
        ]);
    }

    private function removeQuantity(int $variantId): void
    {
        $userId = $this->userId();

        if ($userId === null) {
            $guest = session()->get('guest_cart');

            if (is_array($guest)) {
                unset($guest[$variantId]);
                session()->set('guest_cart', $guest);
            }

            return;
        }

        $cart = (new CartModel())->where('user_id', $userId)->first();

        if ($cart !== null) {
            (new CartItemModel())
                ->where('cart_id', $cart['id'])
                ->where('variant_id', $variantId)
                ->delete();
        }
    }

    private function getOrCreateCartId(int $userId): int
    {
        $carts = new CartModel();
        $cart  = $carts->where('user_id', $userId)->first();

        if ($cart !== null) {
            return (int) $cart['id'];
        }

        return (int) $carts->insert(['user_id' => $userId]);
    }

    /** Cek paket: harus aktif dan produknya juga aktif. */
    private function findVariant(int $variantId): ?array
    {
        $row = db_connect()->table('product_variants v')
            ->select('v.id, v.name, v.stock, p.name AS product_name')
            ->join('products p', 'p.id = v.product_id', 'inner')
            ->where('v.id', $variantId)
            ->where('v.is_active', 1)
            ->where('p.is_active', 1)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    private function result(string $type, string $message): array
    {
        return ['type' => $type, 'message' => $message];
    }
}