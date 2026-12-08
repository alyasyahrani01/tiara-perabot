<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logged_in')) {
            return;
        }

        // Ingat halaman tujuan (hanya untuk permintaan GET) agar bisa kembali setelah login
        if (strtoupper($request->getMethod()) === 'GET') {
            session()->set('redirect_url', current_url());
        }

        return redirect()->to('/login')
            ->with('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses setelah request
    }
}