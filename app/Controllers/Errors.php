<?php

namespace App\Controllers;

class Errors extends BaseController
{
    public function show404(): string
    {
        $this->response->setStatusCode(404);

        return view('errors/not_found', [
            'title' => 'Halaman Tidak Ditemukan',
        ]);
    }
}