<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    public string $name = 'Tiara Perabot';

    public string $description = 'Furniture custom berkualitas tinggi, dibuat sesuai kebutuhan dan selera Anda. Setiap karya adalah ekspresi dari rumah yang Anda impikan.';

    public string $email = 'tiaraperabot01@gmail.com';

    public string $phone = '+62 85-0826-2486';

    public string $address = 'Jl. Danau Belida Km 17.7, Sumber Karya, Binjai Timur';

    // Ongkos kirim & pasang flat
    public float $shippingCost = 350000;

    // Rekening DUMMY untuk simulasi pembayaran (bukan rekening asli)
    public array $bankAccounts = [
        ['bank' => 'BCA',     'number' => '1234 5678 90',     'name' => 'Tiara Perabot (Simulasi)'],
        ['bank' => 'BRI',     'number' => '0987 6543 2101 234', 'name' => 'Tiara Perabot (Simulasi)'],
        ['bank' => 'Mandiri', 'number' => '1230 0045 6789 0',  'name' => 'Tiara Perabot (Simulasi)'],
        ['bank' => 'BNI',     'number' => '0123 4567 89',      'name' => 'Tiara Perabot (Simulasi)'],
    ];
}