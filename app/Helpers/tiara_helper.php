<?php

/**
 * Helper khusus Tiara Perabot.
 * Dimuat otomatis lewat app/Config/Autoload.php.
 */

if (! function_exists('is_logged_in')) {
    /** Apakah pelanggan sedang login? */
    function is_logged_in(): bool
    {
        return (bool) session()->get('logged_in');
    }
}

if (! function_exists('current_user_name')) {
    /** Nama pelanggan yang sedang login. */
    function current_user_name(): string
    {
        $name = (string) session()->get('user_name');

        return $name !== '' ? $name : 'Akun';
    }
}

if (! function_exists('cart_count')) {
    /**
     * Jumlah total barang di keranjang (untuk badge di navbar).
     * - Login  : dari tabel cart_items milik user tersebut.
     * - Tamu   : dari session 'guest_cart' (format: [variant_id => qty]).
     */
    function cart_count(): int
    {
        try {
            if (is_logged_in()) {
                $row = db_connect()
                    ->table('cart_items ci')
                    ->select('COALESCE(SUM(ci.quantity), 0) AS total')
                    ->join('carts c', 'c.id = ci.cart_id')
                    ->where('c.user_id', (int) session()->get('user_id'))
                    ->get()
                    ->getRow();

                return (int) ($row->total ?? 0);
            }

            $guestCart = session()->get('guest_cart');

            return is_array($guestCart) ? (int) array_sum($guestCart) : 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (! function_exists('rupiah')) {
    /** Format angka menjadi rupiah: 5600000 -> Rp 5.600.000 */
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('nav_active')) {
    /**
     * Mengembalikan 'active' jika URL saat ini cocok dengan menu.
     * nav_active('')        -> aktif hanya di beranda
     * nav_active('katalog') -> aktif di /katalog dan /katalog/...
     */
    function nav_active(string $path): string
    {
        $uri = trim(uri_string(), '/');

        if ($path === '') {
            return $uri === '' ? 'active' : '';
        }

        return ($uri === $path || str_starts_with($uri, $path . '/')) ? 'active' : '';
    }
}

if (! function_exists('normalize_identifier')) {
    /**
     * Mendeteksi apakah input adalah email atau nomor HP Indonesia.
     * Hasil: ['type' => 'email'|'phone', 'value' => '...'] atau null jika tidak valid.
     * Nomor HP dinormalkan ke format 08xxxxxxxxxx.
     */
    function normalize_identifier(string $input): ?array
    {
        $input = trim($input);

        if ($input === '') {
            return null;
        }

        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            return ['type' => 'email', 'value' => strtolower($input)];
        }

        $digits = preg_replace('/[\s\-().]/', '', $input);

        if (preg_match('/^(\+62|62|0)(8[0-9]{8,11})$/', $digits, $match)) {
            return ['type' => 'phone', 'value' => '0' . $match[2]];
        }

        return null;
    }
}

if (! function_exists('image_exists')) {
    /**
     * Cek apakah file gambar ada di folder public.
     * image_exists('assets/img/hero.jpg') -> true / false
     */
    function image_exists(?string $path): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        return is_file(FCPATH . ltrim(str_replace('\\', '/', $path), '/'));
    }
}

if (! function_exists('payment_methods')) {
    /** Metode pembayaran simulasi: kunci => [label, keterangan]. */
    function payment_methods(): array
    {
        return [
            'transfer_bank'   => ['Transfer Bank',        'BCA, BRI, Mandiri, BNI'],
            'virtual_account' => ['Virtual Account',      'Bayar otomatis via VA'],
            'qris'            => ['QRIS',                 'Semua dompet digital'],
            'cod'             => ['COD / Bayar Ditempat', 'Hanya untuk area Binjai-Medan'],
        ];
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(string $key): string
    {
        return payment_methods()[$key][0] ?? $key;
    }
}

if (! function_exists('order_status_label')) {
    function order_status_label(string $status): string
    {
        return [
            'pending'       => 'Menunggu',
            'processing'    => 'Diproses',
            'in_production' => 'Dalam Produksi',
            'shipped'       => 'Dikirim',
            'completed'     => 'Selesai',
            'cancelled'     => 'Dibatalkan',
        ][$status] ?? $status;
    }
}

if (! function_exists('payment_status_label')) {
    function payment_status_label(string $status): string
    {
        return [
            'waiting_payment' => 'Menunggu Pembayaran',
            'paid'            => 'Lunas',
            'cod_pending'     => 'Bayar di Tempat',
            'failed'          => 'Gagal',
            'refunded'        => 'Dikembalikan',
        ][$status] ?? $status;
    }
}

if (! function_exists('status_class')) {
    /** Kelas warna badge untuk status pesanan maupun pembayaran. */
    function status_class(string $status): string
    {
        return [
            'paid'            => 'is-success',
            'completed'       => 'is-success',
            'waiting_payment' => 'is-warning',
            'pending'         => 'is-warning',
            'cod_pending'     => 'is-warning',
            'processing'      => 'is-info',
            'in_production'   => 'is-info',
            'shipped'         => 'is-info',
            'cancelled'       => 'is-danger',
            'failed'          => 'is-danger',
            'refunded'        => 'is-danger',
        ][$status] ?? 'is-warning';
    }
}

if (! function_exists('tanggal_id')) {
    /** 2026-11-24 14:05:00 -> 24 November 2026, 14:05 WIB */
    function tanggal_id(?string $datetime, bool $withTime = true): string
    {
        if (empty($datetime)) {
            return '-';
        }

        $ts = strtotime($datetime);

        if ($ts === false) {
            return '-';
        }

        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $text = date('j', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts);

        return $withTime ? $text . ', ' . date('H:i', $ts) . ' WIB' : $text;
    }
}

if (! function_exists('custom_status_label')) {
    function custom_status_label(string $status): string
    {
        return [
            'submitted'     => 'Terkirim',
            'reviewing'     => 'Sedang Ditinjau',
            'quoted'        => 'Penawaran Dikirim',
            'accepted'      => 'Disetujui',
            'in_production' => 'Dalam Produksi',
            'completed'     => 'Selesai',
            'rejected'      => 'Ditolak',
            'cancelled'     => 'Dibatalkan',
        ][$status] ?? $status;
    }
}

if (! function_exists('custom_status_class')) {
    function custom_status_class(string $status): string
    {
        return [
            'submitted'     => 'is-warning',
            'reviewing'     => 'is-info',
            'quoted'        => 'is-info',
            'accepted'      => 'is-success',
            'in_production' => 'is-info',
            'completed'     => 'is-success',
            'rejected'      => 'is-danger',
            'cancelled'     => 'is-danger',
        ][$status] ?? 'is-warning';
    }
}

if (! function_exists('trim_decimal')) {
    /** 120.00 -> 120 ; 60.50 -> 60,5 ; null -> - */
    function trim_decimal($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        $text = number_format((float) $value, 2, ',', '.');
        $text = preg_replace('/,00$/', '', $text);

        return preg_replace('/(,\d)0$/', '$1', $text);
    }
}

if (! function_exists('star_rating')) {
    /** Menampilkan bintang rating (HTML aman: hanya angka yang diproses). */
    function star_rating(int $rating, int $max = 5): string
    {
        $rating = max(0, min($max, $rating));
        $html   = '<span class="tp-stars" role="img" aria-label="Rating ' . $rating . ' dari ' . $max . '">';

        for ($i = 1; $i <= $max; $i++) {
            $html .= '<i class="bi ' . ($i <= $rating ? 'bi-star-fill' : 'bi-star') . '" aria-hidden="true"></i>';
        }

        return $html . '</span>';
    }
}

if (! function_exists('asset_url')) {
    /**
     * URL file di folder public dengan kode versi (waktu ubah file),
     * sehingga browser memuat ulang CSS/JS otomatis setelah file diubah.
     * asset_url('assets/css/main.css') -> http://localhost:8080/assets/css/main.css?v=1732400000
     */
    function asset_url(string $path): string
    {
        $path    = ltrim(str_replace('\\', '/', $path), '/');
        $file    = FCPATH . $path;
        $version = is_file($file) ? (int) filemtime($file) : time();

        return base_url($path) . '?v=' . $version;
    }
}