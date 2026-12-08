<?php

namespace App\Controllers;

use App\Libraries\CartService;
use CodeIgniter\HTTP\RedirectResponse;

class Cart extends BaseController
{
    public function index(): string
    {
        $cart  = new CartService();
        $items = $cart->items();

        return view('cart/index', [
            'title'   => 'Keranjang Belanja',
            'items'   => $items,
            'summary' => $cart->summary($items),
        ]);
    }

    /** Tambah paket ke keranjang. Hanya menerima variant_id; harga diambil dari database. */
    public function add(): RedirectResponse
    {
        $rules = [
            'variant_id' => [
                'label'  => 'Paket',
                'rules'  => 'required|is_natural_no_zero',
                'errors' => [
                    'required'           => 'Silakan pilih paket terlebih dahulu.',
                    'is_natural_no_zero' => 'Paket yang dipilih tidak valid.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $result = (new CartService())->add((int) $this->request->getPost('variant_id'));

        if ($result['type'] === 'error') {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->to('/keranjang')->with($result['type'], $result['message']);
    }

    /** Tambah/kurangi jumlah barang (action = plus | minus). */
    public function update(): RedirectResponse
    {
        $rules = [
            'variant_id' => 'required|is_natural_no_zero',
            'action'     => 'required|in_list[plus,minus]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/keranjang')->with('error', 'Permintaan tidak valid.');
        }

        $delta  = $this->request->getPost('action') === 'plus' ? 1 : -1;
        $result = (new CartService())->change((int) $this->request->getPost('variant_id'), $delta);

        return redirect()->to('/keranjang')->with($result['type'], $result['message']);
    }

    /** Hapus barang dari keranjang. */
    public function remove(): RedirectResponse
    {
        if (! $this->validate(['variant_id' => 'required|is_natural_no_zero'])) {
            return redirect()->to('/keranjang')->with('error', 'Permintaan tidak valid.');
        }

        $result = (new CartService())->remove((int) $this->request->getPost('variant_id'));

        return redirect()->to('/keranjang')->with($result['type'], $result['message']);
    }
}