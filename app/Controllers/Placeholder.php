<?php

namespace App\Controllers;

/**
 * Controller SEMENTARA untuk halaman yang belum dibuat.
 * Akan dihapus setelah semua halaman asli selesai.
 */
class Placeholder extends BaseController
{
    private array $pages = [
        'testimoni' => ['Testimoni Pelanggan', 'Hasil Nyata'],
    ];

    public function soon(string $page = ''): string
    {
        [$pageTitle, $eyebrow] = $this->pages[$page] ?? ['Halaman', 'Segera Hadir'];

        return view('pages/coming_soon', [
            'title'     => $pageTitle,
            'pageTitle' => $pageTitle,
            'eyebrow'   => $eyebrow,
        ]);
    }
}