<?php

namespace App\Controllers;

use App\Models\CustomRequestModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Custom extends BaseController
{
    private const MAX_PHOTO_BYTES = 2097152; // 2 MB

    private const PHOTO_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    // ------------------------------------------------------------
    // FORM
    // ------------------------------------------------------------
    public function index(): string
    {
        $user = (new UserModel())->find($this->userId());

        $defaults = [
            'description'   => '',
            'length_cm'     => '',
            'width_cm'      => '',
            'height_cm'     => '',
            'budget'        => '',
            'contact_name'  => $user['name'] ?? '',
            'contact_phone' => $user['phone'] ?? '',
            'contact_email' => $user['email'] ?? '',
            'city'          => '',
        ];

        return view('custom/index', [
            'title'    => 'Ajukan Furniture Custom',
            'defaults' => $defaults,
        ]);
    }

    // ------------------------------------------------------------
    // SIMPAN PENGAJUAN
    // ------------------------------------------------------------
    public function submit()
    {
        // Batasi 5 pengajuan per menit per pengguna
        if (service('throttler')->check('custom_' . $this->userId(), 5, MINUTE) === false) {
            return redirect()->to('/custom')
                ->with('error', 'Terlalu banyak pengajuan dalam waktu singkat. Coba lagi dalam 1 menit.');
        }

        $post = fn (string $key): string => trim((string) $this->request->getPost($key));

        $old = [
            'description'   => $post('description'),
            'length_cm'     => $post('length_cm'),
            'width_cm'      => $post('width_cm'),
            'height_cm'     => $post('height_cm'),
            'budget'        => $post('budget'),
            'contact_name'  => $post('contact_name'),
            'contact_phone' => $post('contact_phone'),
            'contact_email' => $post('contact_email'),
            'city'          => $post('city'),
        ];

        $errors = [];

        // --- Deskripsi ---
        $descLength = mb_strlen($old['description']);

        if ($old['description'] === '') {
            $errors['description'] = 'Deskripsi kebutuhan wajib diisi.';
        } elseif ($descLength < 20) {
            $errors['description'] = 'Deskripsi terlalu singkat. Ceritakan minimal 20 karakter agar tim kami paham kebutuhanmu.';
        } elseif ($descLength > 2000) {
            $errors['description'] = 'Deskripsi maksimal 2000 karakter.';
        }

        // --- Ukuran (opsional, dalam cm; boleh memakai koma) ---
        $dimensions = ['length_cm' => null, 'width_cm' => null, 'height_cm' => null];
        $dimLabels  = ['length_cm' => 'Panjang', 'width_cm' => 'Lebar', 'height_cm' => 'Tinggi'];

        foreach ($dimLabels as $field => $label) {
            $raw = $old[$field];

            if ($raw === '') {
                continue;
            }

            if (! preg_match('/^\d{1,5}([.,]\d{1,2})?$/', $raw)) {
                $errors[$field] = $label . ' harus berupa angka dalam cm (contoh: 120 atau 60,5).';
                continue;
            }

            $number = (float) str_replace(',', '.', $raw);

            if ($number <= 0 || $number > 10000) {
                $errors[$field] = $label . ' harus lebih dari 0 dan maksimal 10.000 cm.';
                continue;
            }

            $dimensions[$field] = $number;
        }

        // --- Budget (opsional; "5.000.000", "Rp 5.000.000", atau "5000000") ---
        $budget = null;

        if ($old['budget'] !== '') {
            $digits = preg_replace('/^rp\.?\s*/i', '', $old['budget']);
            $digits = str_replace(['.', ' '], '', $digits);

            if (! ctype_digit($digits) || (float) $digits <= 0) {
                $errors['budget'] = 'Budget harus berupa angka, contoh: 5000000.';
            } elseif ((float) $digits > 9999999999) {
                $errors['budget'] = 'Budget terlalu besar.';
            } else {
                $budget = (float) $digits;
            }
        }

        // --- Data kontak ---
        if ($old['contact_name'] === '') {
            $errors['contact_name'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($old['contact_name']) < 3 || mb_strlen($old['contact_name']) > 100) {
            $errors['contact_name'] = 'Nama harus 3 sampai 100 karakter.';
        }

        $phone = null;

        if ($old['contact_phone'] === '') {
            $errors['contact_phone'] = 'No. WhatsApp wajib diisi.';
        } else {
            $normalized = normalize_identifier($old['contact_phone']);

            if ($normalized === null || $normalized['type'] !== 'phone') {
                $errors['contact_phone'] = 'Masukkan nomor WhatsApp yang valid (contoh: 081234567890).';
            } else {
                $phone = $normalized['value'];
            }
        }

        if ($old['contact_email'] !== '') {
            if (mb_strlen($old['contact_email']) > 150 || ! filter_var($old['contact_email'], FILTER_VALIDATE_EMAIL)) {
                $errors['contact_email'] = 'Format email tidak valid.';
            }
        }

        if ($old['city'] === '') {
            $errors['city'] = 'Kota / lokasi wajib diisi.';
        } elseif (mb_strlen($old['city']) < 2 || mb_strlen($old['city']) > 100) {
            $errors['city'] = 'Kota / lokasi harus 2 sampai 100 karakter.';
        }

        // --- Foto referensi (opsional) ---
        $photo     = $this->request->getFile('reference_image');
        $photoExt  = null;
        $hasPhoto  = $photo !== null && $photo->getError() !== UPLOAD_ERR_NO_FILE;

        if ($hasPhoto) {
            if ($photo->getError() === UPLOAD_ERR_INI_SIZE || $photo->getError() === UPLOAD_ERR_FORM_SIZE) {
                $errors['reference_image'] = 'Ukuran foto terlalu besar. Maksimal 2 MB.';
            } elseif (! $photo->isValid()) {
                $errors['reference_image'] = 'Foto gagal diunggah. Silakan coba lagi.';
            } elseif ($photo->getSize() > self::MAX_PHOTO_BYTES) {
                $errors['reference_image'] = 'Ukuran foto terlalu besar. Maksimal 2 MB.';
            } else {
                $mime = (string) $photo->getMimeType();

                if (! isset(self::PHOTO_TYPES[$mime]) || @getimagesize($photo->getTempName()) === false) {
                    $errors['reference_image'] = 'Format foto harus JPG, PNG, atau WEBP.';
                } else {
                    $photoExt = self::PHOTO_TYPES[$mime];
                }
            }
        }

        if ($errors !== []) {
            return redirect()->to('/custom')
                ->with('errors', $errors)
                ->with('old', $old);
        }

        // --- Simpan foto (di luar folder publik, nama acak) ---
        $storedName = null;

        if ($hasPhoto && $photoExt !== null) {
            $dir = WRITEPATH . 'uploads/custom';

            if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
                return redirect()->to('/custom')
                    ->with('error', 'Foto tidak dapat disimpan saat ini. Coba lagi atau kirim tanpa foto.')
                    ->with('old', $old);
            }

            $storedName = bin2hex(random_bytes(12)) . '.' . $photoExt;

            try {
                $photo->move($dir, $storedName);
            } catch (\Throwable $e) {
                log_message('error', 'Upload foto custom gagal: ' . $e->getMessage());

                return redirect()->to('/custom')
                    ->with('error', 'Foto gagal disimpan. Silakan coba lagi.')
                    ->with('old', $old);
            }
        }

        // --- Simpan pengajuan ---
        try {
            $requestNumber = $this->generateRequestNumber();

            (new CustomRequestModel())->insert([
                'request_number'   => $requestNumber,
                'user_id'          => $this->userId(),
                'description'      => $old['description'],
                'length_cm'        => $dimensions['length_cm'],
                'width_cm'         => $dimensions['width_cm'],
                'height_cm'        => $dimensions['height_cm'],
                'estimated_budget' => $budget,
                'reference_image'  => $storedName,
                'contact_name'     => $old['contact_name'],
                'contact_phone'    => $phone,
                'contact_email'    => $old['contact_email'] !== '' ? strtolower($old['contact_email']) : null,
                'city'             => $old['city'],
                'status'           => 'submitted',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Pengajuan custom gagal: ' . $e->getMessage());

            if ($storedName !== null) {
                @unlink(WRITEPATH . 'uploads/custom/' . $storedName);
            }

            return redirect()->to('/custom')
                ->with('error', 'Terjadi kesalahan saat menyimpan pengajuan. Silakan coba lagi.')
                ->with('old', $old);
        }

        // Redirect ke halaman GET agar refresh tidak mengirim pengajuan ganda
        return redirect()->to('/custom/berhasil/' . $requestNumber);
    }

    // ------------------------------------------------------------
    // KONFIRMASI, DETAIL, FOTO
    // ------------------------------------------------------------
    public function success(string $number = ''): string
    {
        return view('custom/success', [
            'title'   => 'Pengajuan Terkirim',
            'request' => $this->findOwned($number),
        ]);
    }

    public function show(string $number = ''): string
    {
        $request = $this->findOwned($number);

        return view('custom/show', [
            'title'   => 'Pengajuan ' . $request['request_number'],
            'request' => $request,
        ]);
    }

    /** Menampilkan foto referensi, hanya untuk pemilik pengajuan. */
    public function photo(string $number = ''): ResponseInterface
    {
        $request = $this->findOwned($number);
        $name    = basename((string) $request['reference_image']);
        $path    = WRITEPATH . 'uploads/custom/' . $name;

        if ($name === '' || ! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);

        if (! is_string($mime) || ! isset(self::PHOTO_TYPES[$mime])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, max-age=3600')
            ->setBody((string) file_get_contents($path));
    }

    // ------------------------------------------------------------
    // PRIVAT
    // ------------------------------------------------------------
    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    /** Pengajuan hanya bisa dibuka pemiliknya; selain itu 404. */
    private function findOwned(string $number): array
    {
        $request = (new CustomRequestModel())
            ->where('request_number', $number)
            ->where('user_id', $this->userId())
            ->first();

        if ($request === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $request;
    }

    /** Format CR-2026-08412, dicek agar unik. */
    private function generateRequestNumber(): string
    {
        $model = new CustomRequestModel();

        for ($i = 0; $i < 10; $i++) {
            $number = 'CR-' . date('Y') . '-' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);

            if ($model->where('request_number', $number)->countAllResults() === 0) {
                return $number;
            }
        }

        throw new \RuntimeException('Gagal membuat nomor pengajuan unik.');
    }
}