<?php

namespace App\Controllers;

use App\Libraries\CartService;
use App\Libraries\OrderService;
use App\Models\UserModel;

class Checkout extends BaseController
{
    public function index()
    {
        $cart  = new CartService();
        $items = $cart->items();

        if (($problem = $this->cartProblem($items)) !== null) {
            return redirect()->to('/keranjang')->with('warning', $problem);
        }

        // Isi awal form dari akun pelanggan
        $user = (new UserModel())->find((int) session()->get('user_id'));

        $defaults = [
            'recipient_name'   => $user['name'] ?? '',
            'recipient_phone'  => $user['phone'] ?? '',
            'shipping_address' => '',
            'city'             => '',
            'postal_code'      => '',
            'note'             => '',
            'payment_method'   => '',
        ];

        return view('checkout/index', [
            'title'     => 'Checkout',
            'items'     => $items,
            'summary'   => $cart->summary($items),
            'signature' => $this->signature($items),
            'methods'   => payment_methods(),
            'defaults'  => $defaults,
        ]);
    }

    public function process()
    {
        $cart  = new CartService();
        $items = $cart->items();

        if (($problem = $this->cartProblem($items)) !== null) {
            return redirect()->to('/keranjang')->with('warning', $problem);
        }

        // Harga/jumlah berubah sejak halaman checkout dibuka? Minta pelanggan memeriksa ulang.
        $posted = (string) $this->request->getPost('cart_signature');

        if (! hash_equals($this->signature($items), $posted)) {
            return redirect()->to('/checkout')
                ->with('warning', 'Isi keranjang atau harga berubah. Mohon periksa kembali pesananmu.');
        }

        $methodKeys = implode(',', array_keys(payment_methods()));

        $rules = [
            'recipient_name' => [
                'label'  => 'Nama penerima',
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama penerima wajib diisi.',
                    'min_length' => 'Nama penerima minimal 3 karakter.',
                    'max_length' => 'Nama penerima maksimal 100 karakter.',
                ],
            ],
            'recipient_phone' => [
                'label'  => 'No.HP',
                'rules'  => 'required|max_length[20]',
                'errors' => [
                    'required'   => 'No.HP wajib diisi.',
                    'max_length' => 'No.HP terlalu panjang.',
                ],
            ],
            'shipping_address' => [
                'label'  => 'Alamat lengkap',
                'rules'  => 'required|min_length[10]|max_length[500]',
                'errors' => [
                    'required'   => 'Alamat lengkap wajib diisi.',
                    'min_length' => 'Alamat terlalu singkat. Tulis jalan, nomor, dan patokan.',
                    'max_length' => 'Alamat maksimal 500 karakter.',
                ],
            ],
            'city' => [
                'label'  => 'Kota',
                'rules'  => 'required|min_length[2]|max_length[100]',
                'errors' => [
                    'required'   => 'Kota wajib diisi.',
                    'min_length' => 'Nama kota terlalu pendek.',
                    'max_length' => 'Nama kota terlalu panjang.',
                ],
            ],
            'postal_code' => [
                'label'  => 'Kode pos',
                'rules'  => 'required|exact_length[5]|is_natural',
                'errors' => [
                    'required'     => 'Kode pos wajib diisi.',
                    'exact_length' => 'Kode pos harus 5 digit angka.',
                    'is_natural'   => 'Kode pos harus 5 digit angka.',
                ],
            ],
            'note' => [
                'label'  => 'Catatan',
                'rules'  => 'permit_empty|max_length[500]',
                'errors' => [
                    'max_length' => 'Catatan maksimal 500 karakter.',
                ],
            ],
            'payment_method' => [
                'label'  => 'Metode pembayaran',
                'rules'  => 'required|in_list[' . $methodKeys . ']',
                'errors' => [
                    'required' => 'Pilih metode pembayaran terlebih dahulu.',
                    'in_list'  => 'Metode pembayaran tidak valid.',
                ],
            ],
        ];

        $data = [
            'recipient_name'   => trim((string) $this->request->getPost('recipient_name')),
            'recipient_phone'  => trim((string) $this->request->getPost('recipient_phone')),
            'shipping_address' => trim((string) $this->request->getPost('shipping_address')),
            'city'             => trim((string) $this->request->getPost('city')),
            'postal_code'      => trim((string) $this->request->getPost('postal_code')),
            'note'             => trim((string) $this->request->getPost('note')),
            'payment_method'   => (string) $this->request->getPost('payment_method'),
        ];

        $errors = [];

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();
        }

        // No.HP harus nomor HP Indonesia yang valid; disimpan dalam format 08xxxxxxxxxx
        if (! isset($errors['recipient_phone']) && $data['recipient_phone'] !== '') {
            $phone = normalize_identifier($data['recipient_phone']);

            if ($phone === null || $phone['type'] !== 'phone') {
                $errors['recipient_phone'] = 'Masukkan nomor HP yang valid (contoh: 081234567890).';
            } else {
                $data['recipient_phone'] = $phone['value'];
            }
        }

        // COD hanya untuk Binjai dan Medan
        if (! isset($errors['payment_method']) && ! isset($errors['city'])
            && $data['payment_method'] === 'cod'
            && ! preg_match('/binjai|medan/i', $data['city'])) {
            $errors['payment_method'] = 'COD hanya tersedia untuk area Binjai dan Medan. Pilih metode lain atau ubah kota.';
        }

        if ($errors !== []) {
            return redirect()->to('/checkout')
                ->with('errors', $errors)
                ->with('old', $data);
        }

        try {
            $result = (new OrderService())->createFromCart((int) session()->get('user_id'), $data, $items);
        } catch (\DomainException $e) {
            return redirect()->to('/keranjang')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            log_message('error', 'Checkout gagal: ' . $e->getMessage());

            return redirect()->to('/checkout')
                ->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.')
                ->with('old', $data);
        }

        // Redirect ke halaman loading (GET) agar refresh tidak membuat pesanan ganda.
        // Flag 'just_ordered' membuat halaman loading hanya tampil sekali setelah checkout.
        return redirect()->to('/pesanan/memproses/' . $result['order_number'])
            ->with('just_ordered', $result['order_number']);
    }

    /** Pesan masalah pada keranjang, atau null jika siap checkout. */
    private function cartProblem(array $items): ?string
    {
        if ($items === []) {
            return 'Keranjangmu masih kosong.';
        }

        foreach ($items as $item) {
            if ($item['out_of_stock']) {
                return 'Ada barang yang stoknya habis. Hapus barang tersebut dari keranjang untuk melanjutkan.';
            }
        }

        return null;
    }

    /** Sidik jari isi keranjang (varian, jumlah, harga) untuk mendeteksi perubahan. */
    private function signature(array $items): string
    {
        $parts = array_map(
            static fn ($i) => [(int) $i['variant_id'], (int) $i['quantity'], (string) $i['price']],
            $items
        );

        return hash('sha256', json_encode($parts));
    }
}