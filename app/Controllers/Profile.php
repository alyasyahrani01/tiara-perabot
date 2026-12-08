<?php

namespace App\Controllers;

use App\Models\CustomRequestModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Profile extends BaseController
{
    // ------------------------------------------------------------
    // TAMPILKAN PROFIL
    // ------------------------------------------------------------
    public function index()
    {
        $user = (new UserModel())->find($this->userId());

        if ($user === null) {
            // Akun sudah tidak ada (misalnya database direset): keluarkan dari session
            $session = session();
            $session->remove(['logged_in', 'user_id', 'user_name', 'user_role', 'redirect_url']);
            $session->regenerate(true);

            return redirect()->to('/login')
                ->with('error', 'Akun tidak ditemukan. Silakan masuk kembali.');
        }

        return view('profile/index', [
            'title'         => 'Profil Saya',
            'user'          => $user,
            'orderCount'    => (new OrderModel())->where('user_id', $user['id'])->countAllResults(),
            'requestCount'  => (new CustomRequestModel())->where('user_id', $user['id'])->countAllResults(),
        ]);
    }

    // ------------------------------------------------------------
    // SIMPAN DATA AKUN (nama, email, no. HP)
    // ------------------------------------------------------------
    public function update()
    {
        $userId = $this->userId();
        $users  = new UserModel();

        $name       = trim((string) $this->request->getPost('name'));
        $emailInput = trim((string) $this->request->getPost('email'));
        $phoneInput = trim((string) $this->request->getPost('phone'));

        $old    = ['name' => $name, 'email' => $emailInput, 'phone' => $phoneInput];
        $errors = [];

        // --- Nama ---
        if ($name === '') {
            $errors['name'] = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
            $errors['name'] = 'Nama lengkap harus 3 sampai 100 karakter.';
        }

        // --- Email (opsional jika No. HP diisi) ---
        $email = null;

        if ($emailInput !== '') {
            if (mb_strlen($emailInput) > 150 || ! filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Format email tidak valid.';
            } else {
                $email = strtolower($emailInput);
            }
        }

        // --- No. HP (opsional jika email diisi), disimpan format 08xxxxxxxxxx ---
        $phone = null;

        if ($phoneInput !== '') {
            $normalized = normalize_identifier($phoneInput);

            if ($normalized === null || $normalized['type'] !== 'phone') {
                $errors['phone'] = 'Masukkan nomor HP yang valid (contoh: 081234567890).';
            } else {
                $phone = $normalized['value'];
            }
        }

        // Minimal salah satu harus ada, karena dipakai untuk login
        if ($emailInput === '' && $phoneInput === '') {
            $errors['email'] = 'Isi minimal salah satu: email atau nomor HP, agar kamu tetap bisa masuk.';
        }

        // --- Cek duplikasi dengan akun lain ---
        if ($email !== null && ! isset($errors['email'])) {
            $taken = $users->where('email', $email)->where('id !=', $userId)->first();

            if ($taken !== null) {
                $errors['email'] = 'Email ini sudah dipakai akun lain.';
            }
        }

        if ($phone !== null && ! isset($errors['phone'])) {
            $taken = $users->where('phone', $phone)->where('id !=', $userId)->first();

            if ($taken !== null) {
                $errors['phone'] = 'Nomor HP ini sudah dipakai akun lain.';
            }
        }

        if ($errors !== []) {
            return redirect()->to('/profil')
                ->with('errors', $errors)
                ->with('old', $old);
        }

        try {
            $users->update($userId, [
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Update profil gagal: ' . $e->getMessage());

            return redirect()->to('/profil')
                ->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.')
                ->with('old', $old);
        }

        // Nama di navbar ikut berubah
        session()->set('user_name', $name);

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    // ------------------------------------------------------------
    // UBAH KATA SANDI
    // ------------------------------------------------------------
    public function password()
    {
        $userId = $this->userId();

        // Batasi percobaan: 5 kali per menit
        if (service('throttler')->check('pw_' . $userId, 5, MINUTE) === false) {
            return redirect()->to('/profil#password')
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.');
        }

        $users = new UserModel();
        $user  = $users->find($userId);

        if ($user === null) {
            return redirect()->to('/profil');
        }

        // Kata sandi tidak di-trim dan tidak pernah dikirim balik ke form
        $current = (string) $this->request->getPost('current_password');
        $new     = (string) $this->request->getPost('new_password');
        $confirm = (string) $this->request->getPost('new_password_confirm');

        $errors = [];

        if ($current === '') {
            $errors['current_password'] = 'Kata sandi saat ini wajib diisi.';
        } elseif (! password_verify($current, $user['password_hash'])) {
            $errors['current_password'] = 'Kata sandi saat ini salah.';
        }

        if ($new === '') {
            $errors['new_password'] = 'Kata sandi baru wajib diisi.';
        } elseif (strlen($new) < 8) {
            $errors['new_password'] = 'Kata sandi baru minimal 8 karakter.';
        } elseif (strlen($new) > 72) {
            $errors['new_password'] = 'Kata sandi baru maksimal 72 karakter.';
        } elseif (! preg_match('/[A-Za-z]/', $new) || ! preg_match('/\d/', $new)) {
            $errors['new_password'] = 'Kata sandi baru harus mengandung huruf dan angka.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'Kata sandi baru harus berbeda dari yang lama.';
        }

        if ($confirm === '') {
            $errors['new_password_confirm'] = 'Konfirmasi kata sandi baru wajib diisi.';
        } elseif ($confirm !== $new) {
            $errors['new_password_confirm'] = 'Konfirmasi kata sandi tidak sama.';
        }

        if ($errors !== []) {
            return redirect()->to('/profil#password')->with('pw_errors', $errors);
        }

        try {
            $users->update($userId, ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        } catch (\Throwable $e) {
            log_message('error', 'Ubah kata sandi gagal: ' . $e->getMessage());

            return redirect()->to('/profil#password')
                ->with('error', 'Kata sandi gagal diubah. Silakan coba lagi.');
        }

        // ID session baru setelah perubahan kredensial
        session()->regenerate();

        return redirect()->to('/profil#password')->with('success', 'Kata sandi berhasil diubah.');
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }
}