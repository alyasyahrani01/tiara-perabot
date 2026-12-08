<?php

namespace App\Controllers;

use App\Models\CustomRequestModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\TestimonialModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Orders extends BaseController
{
    /** Riwayat pesanan dan pengajuan custom milik pelanggan yang login. */
    public function index(): string
    {
        $orders = (new OrderModel())
            ->where('user_id', $this->userId())
            ->orderBy('id', 'DESC')
            ->findAll();

        $counts = [];

        if ($orders !== []) {
            $rows = db_connect()->table('order_items')
                ->select('order_id, SUM(quantity) AS qty')
                ->whereIn('order_id', array_column($orders, 'id'))
                ->groupBy('order_id')
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $counts[(int) $row['order_id']] = (int) $row['qty'];
            }
        }

        $requests = (new CustomRequestModel())
            ->where('user_id', $this->userId())
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('orders/index', [
            'title'    => 'Lacak Pesanan',
            'orders'   => $orders,
            'counts'   => $counts,
            'requests' => $requests,
        ]);
    }

    /** Halaman animasi loading, tampil sekali tepat setelah checkout. */
    public function processing(string $number = '')
    {
        $order = $this->findOwned($number);

        // Dibuka tanpa melalui checkout (refresh, tombol Back, link langsung)? Langsung ke halaman sukses.
        if (session()->getFlashdata('just_ordered') !== $order['order_number']) {
            return redirect()->to('/pesanan/berhasil/' . $order['order_number']);
        }

        return view('orders/processing', [
            'title' => 'Memproses Pesanan',
            'order' => $order,
        ]);
    }

    /** Halaman "Pesanan Diterima" setelah checkout. */
    public function success(string $number = ''): string
    {
        $order = $this->findOwned($number);

        return view('orders/success', [
            'title' => 'Pesanan Diterima',
            'order' => $order,
        ]);
    }

    /** Detail dan status satu pesanan (termasuk ulasan jika pesanan selesai). */
    public function show(string $number = ''): string
    {
        $order = $this->findOwned($number);
        $items = (new OrderItemModel())
            ->where('order_id', $order['id'])
            ->orderBy('id', 'ASC')
            ->findAll();

        $reviewable = [];
        $reviews    = [];

        if ($order['order_status'] === 'completed') {
            // Daftar produk unik di pesanan (produk yang sudah dihapus tidak bisa diulas)
            $seen = [];

            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);

                if ($productId > 0 && ! isset($seen[$productId])) {
                    $seen[$productId] = true;
                    $reviewable[]     = [
                        'product_id'   => $productId,
                        'product_name' => $item['product_name'],
                    ];
                }
            }

            // Ulasan yang sudah dikirim untuk pesanan ini
            $rows = (new TestimonialModel())
                ->where('user_id', $this->userId())
                ->where('order_id', $order['id'])
                ->findAll();

            foreach ($rows as $row) {
                $reviews[(int) $row['product_id']] = $row;
            }
        }

        return view('orders/show', [
            'title'      => 'Pesanan ' . $order['order_number'],
            'order'      => $order,
            'items'      => $items,
            'reviewable' => $reviewable,
            'reviews'    => $reviews,
        ]);
    }

    /** SIMULASI: konfirmasi pembayaran (bukan transaksi bank sungguhan). */
    public function pay(string $number = '')
    {
        $order = $this->findOwned($number);

        if ($order['payment_method'] === 'cod'
            || $order['payment_status'] !== 'waiting_payment'
            || $order['order_status'] === 'cancelled') {
            return redirect()->to('/pesanan/' . $order['order_number'])
                ->with('info', 'Pesanan ini tidak memerlukan konfirmasi pembayaran.');
        }

        $now = date('Y-m-d H:i:s');

        // Syarat payment_status di WHERE mencegah konfirmasi ganda
        db_connect()->table('orders')
            ->where('id', $order['id'])
            ->where('payment_status', 'waiting_payment')
            ->update([
                'payment_status' => 'paid',
                'paid_at'        => $now,
                'order_status'   => $order['order_status'] === 'pending' ? 'processing' : $order['order_status'],
                'updated_at'     => $now,
            ]);

        return redirect()->to('/pesanan/' . $order['order_number'])
            ->with('success', 'Pembayaran simulasi dikonfirmasi. Pesananmu sedang diproses.');
    }

    /** Mengirim ulasan untuk satu produk dalam pesanan yang sudah selesai. */
    public function review(string $number = '')
    {
        $order = $this->findOwned($number);
        $back  = '/pesanan/' . $order['order_number'] . '#ulasan';

        if ($order['order_status'] !== 'completed') {
            return redirect()->to('/pesanan/' . $order['order_number'])
                ->with('error', 'Ulasan hanya bisa diberikan setelah pesanan selesai.');
        }

        $productId = (int) $this->request->getPost('product_id');
        $rating    = (int) $this->request->getPost('rating');
        $comment   = trim((string) $this->request->getPost('comment'));
        $old       = ['product_id' => $productId, 'rating' => $rating, 'comment' => $comment];

        // Produk harus benar-benar ada di pesanan ini
        $item = $productId > 0
            ? (new OrderItemModel())->where('order_id', $order['id'])->where('product_id', $productId)->first()
            : null;

        if ($item === null) {
            return redirect()->to($back)->with('error', 'Produk yang diulas tidak ditemukan di pesanan ini.');
        }

        $errors = [];

        if ($rating < 1 || $rating > 5) {
            $errors['rating'] = 'Pilih rating 1 sampai 5 bintang.';
        }

        $length = mb_strlen($comment);

        if ($comment === '') {
            $errors['comment'] = 'Ulasan wajib diisi.';
        } elseif ($length < 10) {
            $errors['comment'] = 'Ulasan terlalu singkat. Tulis minimal 10 karakter.';
        } elseif ($length > 1000) {
            $errors['comment'] = 'Ulasan maksimal 1000 karakter.';
        }

        if ($errors !== []) {
            return redirect()->to($back)
                ->with('errors', $errors)
                ->with('old_review', $old);
        }

        $model = new TestimonialModel();

        // Satu ulasan per produk per pesanan
        $exists = $model
            ->where('user_id', $this->userId())
            ->where('order_id', $order['id'])
            ->where('product_id', $productId)
            ->first();

        if ($exists !== null) {
            return redirect()->to($back)->with('info', 'Kamu sudah memberikan ulasan untuk produk ini.');
        }

        try {
            $model->insert([
                'user_id'      => $this->userId(),
                'order_id'     => (int) $order['id'],
                'product_id'   => $productId,
                'rating'       => $rating,
                'comment'      => $comment,
                'location'     => $order['city'],
                'is_published' => 1,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Simpan ulasan gagal: ' . $e->getMessage());

            return redirect()->to($back)
                ->with('error', 'Ulasan gagal disimpan. Silakan coba lagi.')
                ->with('old_review', $old);
        }

        return redirect()->to($back)->with('success', 'Terima kasih! Ulasanmu sudah kami terima.');
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    /** Pesanan hanya bisa dibuka pemiliknya; selain itu 404. */
    private function findOwned(string $number): array
    {
        $order = (new OrderModel())
            ->where('order_number', $number)
            ->where('user_id', $this->userId())
            ->first();

        if ($order === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $order;
    }
}