<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    // ------------------------------------------------------------
    // LOGIN
    // ------------------------------------------------------------
    public function login(): string
    {
        return view('auth/login', [
            'title' => 'Masuk',
            'image' => 'assets/img/auth-login.jpg',
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        // Batasi percobaan login: maksimal 10 kali per menit per IP
        $throttler = service('throttler');
        if ($throttler->check('login_' . md5($this->request->getIPAddress()), 10, MINUTE) === false) {
            return redirect()->to('/login')
                ->with('error', 'Terlalu banyak percobaan masuk. Coba lagi dalam 1 menit.');
        }

        $rules = [
            'identifier' => [
                'label'  => 'Email atau No.HP',
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Email atau No.HP wajib diisi.',
                    'max_length' => 'Email atau No.HP terlalu panjang.',
                ],
            ],
            'password' => [
                'label'  => 'Kata sandi',
                'rules'  => 'required|max_length[72]',
                'errors' => [
                    'required'   => 'Kata sandi wajib diisi.',
                    'max_length' => 'Kata sandi terlalu panjang.',
                ],
            ],
        ];

        $inputIdentifier = trim((string) $this->request->getPost('identifier'));

        if (! $this->validate($rules)) {
            return redirect()->to('/login')
                ->with('errors', $this->validator->getErrors())
                ->with('old', ['identifier' => $inputIdentifier]);
        }

        $password   = (string) $this->request->getPost('password');
        $identifier = normalize_identifier($inputIdentifier);
        $user       = null;

        if ($identifier !== null) {
            // 'type' hanya bisa bernilai 'email' atau 'phone' (hasil helper), jadi aman
            $user = (new UserModel())->where($identifier['type'], $identifier['value'])->first();
        }

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to('/login')
                ->with('error', 'Email/No. HP atau kata sandi salah.')
                ->with('old', ['identifier' => $inputIdentifier]);
        }

        // Login berhasil: buat ID session baru (cegah session fixation)
        $session = session();
        $session->regenerate();
        $session->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);
        
        // Gabungkan keranjang tamu ke keranjang pelanggan
        (new \App\Libraries\CartService())->mergeGuestIntoUser();

        // Kembali ke halaman yang tadi dituju (jika ada)
        $target = $session->get('redirect_url');
        $session->remove('redirect_url');

        return redirect()->to($target ?: '/')
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    // ------------------------------------------------------------
    // REGISTER
    // ------------------------------------------------------------
    public function register(): string
    {
        return view('auth/register', [
            'title' => 'Buat Akun',
            'image' => 'assets/img/auth-register.jpg',
        ]);
    }

    public function attemptRegister(): RedirectResponse
    {
        $rules = [
            'name' => [
                'label'  => 'Nama lengkap',
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama lengkap minimal 3 karakter.',
                    'max_length' => 'Nama lengkap maksimal 100 karakter.',
                ],
            ],
            'identifier' => [
                'label'  => 'Email atau No.HP',
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Email atau No.HP wajib diisi.',
                    'max_length' => 'Email atau No.HP terlalu panjang.',
                ],
            ],
            'password' => [
                'label'  => 'Kata sandi',
                'rules'  => 'required|min_length[8]|max_length[72]',
                'errors' => [
                    'required'   => 'Kata sandi wajib diisi.',
                    'min_length' => 'Kata sandi minimal 8 karakter.',
                    'max_length' => 'Kata sandi maksimal 72 karakter.',
                ],
            ],
            'password_confirm' => [
                'label'  => 'Konfirmasi kata sandi',
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi kata sandi wajib diisi.',
                    'matches'  => 'Konfirmasi kata sandi tidak sama.',
                ],
            ],
        ];

        $name            = trim((string) $this->request->getPost('name'));
        $inputIdentifier = trim((string) $this->request->getPost('identifier'));
        $old             = ['name' => $name, 'identifier' => $inputIdentifier];

        $errors = [];

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();
        }

        $password = (string) $this->request->getPost('password');

        // Aturan tambahan kata sandi: harus ada huruf dan angka
        if (! isset($errors['password']) && $password !== '') {
            if (! preg_match('/[A-Za-z]/', $password) || ! preg_match('/\d/', $password)) {
                $errors['password'] = 'Kata sandi harus mengandung huruf dan angka.';
            }
        }

        // Deteksi email / nomor HP
        $identifier = null;
        if (! isset($errors['identifier']) && $inputIdentifier !== '') {
            $identifier = normalize_identifier($inputIdentifier);

            if ($identifier === null) {
                $errors['identifier'] = 'Masukkan email yang valid atau nomor HP (contoh: 081234567890).';
            }
        }

        // Cek duplikasi
        $users = new UserModel();
        if ($identifier !== null && ! isset($errors['identifier'])) {
            $exists = $users->where($identifier['type'], $identifier['value'])->first();

            if ($exists !== null) {
                $errors['identifier'] = $identifier['type'] === 'email'
                    ? 'Email ini sudah terdaftar. Silakan masuk.'
                    : 'Nomor HP ini sudah terdaftar. Silakan masuk.';
            }
        }

        if (! empty($errors)) {
            return redirect()->to('/register')
                ->with('errors', $errors)
                ->with('old', $old);
        }

        $users->insert([
            'name'          => $name,
            $identifier['type'] => $identifier['value'],
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'customer',
        ]);

        return redirect()->to('/login')
            ->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }

    // ------------------------------------------------------------
    // LOGOUT (hanya lewat POST + CSRF)
    // ------------------------------------------------------------
    public function logout(): RedirectResponse
    {
        $session = session();
        $session->remove(['logged_in', 'user_id', 'user_name', 'user_role', 'redirect_url']);
        $session->regenerate(true);

        return redirect()->to('/')
            ->with('success', 'Kamu sudah keluar. Sampai jumpa lagi!');
    }
}