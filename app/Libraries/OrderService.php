<?php

namespace App\Libraries;

use App\Models\CartModel;

class OrderService
{
    /**
     * Membuat pesanan dari isi keranjang dalam SATU transaksi database.
     *
     * @param int   $userId  ID pelanggan (dari session)
     * @param array $data    recipient_name, recipient_phone, shipping_address, city,
     *                       postal_code, note, payment_method
     * @param array $items   hasil CartService::items() (hanya variant_id & quantity yang dipakai)
     *
     * @return array ['order_id' => int, 'order_number' => string]
     *
     * @throws \DomainException  pesan aman untuk ditampilkan ke pelanggan
     */
    public function createFromCart(int $userId, array $data, array $items): array
    {
        if ($items === []) {
            throw new \DomainException('Keranjang belanja kosong.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // 1) Kunci baris varian agar stok tidak diambil pesanan lain bersamaan
            $variantIds = array_map(static fn ($i) => (int) $i['variant_id'], $items);
            sort($variantIds);

            $locked = $db->query(
                'SELECT v.id, v.name, v.dimension, v.finishing, v.price, v.stock, v.is_active AS v_active,
                        p.id AS product_id, p.name AS product_name, p.is_active AS p_active
                 FROM product_variants v
                 INNER JOIN products p ON p.id = v.product_id
                 WHERE v.id IN ?
                 ORDER BY v.id
                 FOR UPDATE',
                [$variantIds]
            )->getResultArray();

            $byId = [];
            foreach ($locked as $row) {
                $byId[(int) $row['id']] = $row;
            }

            // 2) Validasi stok dan hitung total dari HARGA DATABASE
            $lines    = [];
            $subtotal = 0.0;

            foreach ($items as $item) {
                $variantId = (int) $item['variant_id'];
                $qty       = (int) $item['quantity'];
                $variant   = $byId[$variantId] ?? null;

                if ($variant === null || ! (int) $variant['v_active'] || ! (int) $variant['p_active']) {
                    throw new \DomainException('Ada produk di keranjang yang sudah tidak tersedia. Silakan periksa keranjangmu.');
                }

                $stock = (int) $variant['stock'];

                if ($qty < 1 || $qty > $stock) {
                    throw new \DomainException(
                        'Stok ' . $variant['product_name'] . ' (' . $variant['name'] . ') tidak mencukupi. Tersisa ' . $stock . '.'
                    );
                }

                $price     = (float) $variant['price'];
                $lineTotal = round($price * $qty, 2);
                $subtotal += $lineTotal;

                $lines[] = [
                    'product_id'   => (int) $variant['product_id'],
                    'variant_id'   => $variantId,
                    'product_name' => $variant['product_name'],
                    'variant_name' => $variant['name'],
                    'dimension'    => $variant['dimension'],
                    'finishing'    => $variant['finishing'],
                    'unit_price'   => $price,
                    'quantity'     => $qty,
                    'subtotal'     => $lineTotal,
                ];
            }

            $shipping = (float) config('Site')->shippingCost;
            $total    = round($subtotal + $shipping, 2);

            // 3) Nomor pesanan unik + data pembayaran simulasi
            $orderNumber = $this->generateOrderNumber();
            $method      = $data['payment_method'];
            $now         = date('Y-m-d H:i:s');

            $paymentStatus = $method === 'cod' ? 'cod_pending' : 'waiting_payment';

            switch ($method) {
                case 'virtual_account':
                    $reference = '8808' . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
                    break;
                case 'transfer_bank':
                    $reference = 'TRF-' . $orderNumber;
                    break;
                case 'qris':
                    $reference = 'QRIS-' . $orderNumber;
                    break;
                default:
                    $reference = null;
            }

            // 4) Simpan pesanan
            $db->table('orders')->insert([
                'order_number'      => $orderNumber,
                'user_id'           => $userId,
                'recipient_name'    => $data['recipient_name'],
                'recipient_phone'   => $data['recipient_phone'],
                'shipping_address'  => $data['shipping_address'],
                'city'              => $data['city'],
                'postal_code'       => $data['postal_code'],
                'note'              => $data['note'] !== '' ? $data['note'] : null,
                'payment_method'    => $method,
                'payment_status'    => $paymentStatus,
                'payment_reference' => $reference,
                'paid_at'           => null,
                'order_status'      => 'pending',
                'subtotal'          => $subtotal,
                'shipping_cost'     => $shipping,
                'total'             => $total,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            $orderId = (int) $db->insertID();

            // 5) Simpan item (SNAPSHOT nama & harga) dan kurangi stok
            $itemRows = [];

            foreach ($lines as $line) {
                $itemRows[] = $line + [
                    'order_id'   => $orderId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $db->table('product_variants')
                    ->set('stock', 'stock - ' . (int) $line['quantity'], false)
                    ->set('updated_at', $now)
                    ->where('id', $line['variant_id'])
                    ->where('stock >=', $line['quantity'])
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new \DomainException(
                        'Stok ' . $line['product_name'] . ' (' . $line['variant_name'] . ') baru saja berubah. Silakan coba lagi.'
                    );
                }
            }

            $db->table('order_items')->insertBatch($itemRows);

            // 6) Kosongkan keranjang
            $cart = (new CartModel())->where('user_id', $userId)->first();

            if ($cart !== null) {
                $db->table('cart_items')->where('cart_id', $cart['id'])->delete();
            }

            $db->transCommit();

            return ['order_id' => $orderId, 'order_number' => $orderNumber];
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    /** Format TP-2026-08412, dicek agar tidak sama dengan pesanan lain. */
    private function generateOrderNumber(): string
    {
        $db = db_connect();

        for ($i = 0; $i < 10; $i++) {
            $number = 'TP-' . date('Y') . '-' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);

            if ($db->table('orders')->where('order_number', $number)->countAllResults() === 0) {
                return $number;
            }
        }

        throw new \RuntimeException('Gagal membuat nomor pesanan unik.');
    }
}