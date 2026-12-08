<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $names      = ['Paket Basic', 'Paket Standard', 'Paket Premium', 'Paket Grand'];
        $finishings = ['Finishing Natural', 'Finishing Walnut', 'Finishing Glossy', 'Finishing Custom Premium'];
        $stocks     = [15, 10, 6, 3];

        // product_id => ukuran (4 paket) dan harga (4 paket)
        $products = [
            1  => [
                'dimensions' => ['120×60×200 cm', '140×60×200 cm', '160×60×210 cm', '200×65×220 cm'],
                'prices'     => [4800000, 5600000, 6800000, 8400000],
            ],
            2  => [
                'dimensions' => ['90×55×190 cm', '120×55×200 cm', '150×60×200 cm', '180×60×210 cm'],
                'prices'     => [3200000, 3900000, 4700000, 5800000],
            ],
            3  => [
                'dimensions' => ['120×200×100 cm', '140×200×110 cm', '160×200×110 cm', '180×200×115 cm'],
                'prices'     => [6500000, 7800000, 9200000, 11500000],
            ],
            4  => [
                'dimensions' => ['120×200×90 cm', '140×200×95 cm', '160×200×95 cm', '180×200×100 cm'],
                'prices'     => [3900000, 4800000, 5600000, 6400000],
            ],
            5  => [
                'dimensions' => ['40×40×55 cm', '45×45×60 cm', '50×50×60 cm', '60×60×65 cm'],
                'prices'     => [650000, 850000, 1100000, 1450000],
            ],
            6  => [
                'dimensions' => ['120×80×75 cm', '150×90×75 cm', '180×100×75 cm', '200×110×75 cm'],
                'prices'     => [3800000, 5200000, 6900000, 8800000],
            ],
            7  => [
                'dimensions' => ['40×45×85 cm', '42×48×88 cm', '45×50×90 cm', '48×52×92 cm'],
                'prices'     => [550000, 750000, 950000, 1250000],
            ],
            8  => [
                'dimensions' => ['60×70×80 cm', '65×75×85 cm', '70×80×90 cm', '75×85×95 cm'],
                'prices'     => [1850000, 2450000, 3200000, 4200000],
            ],
            9  => [
                'dimensions' => ['40×35×50 cm', '45×40×55 cm', '50×40×60 cm', '60×45×60 cm'],
                'prices'     => [1200000, 1600000, 2100000, 2800000],
            ],
            10 => [
                'dimensions' => ['40×35×50 cm', '45×40×55 cm', '50×40×60 cm', '60×45×60 cm'],
                'prices'     => [950000, 1350000, 1800000, 2400000],
            ],
        ];

        $variants = [];

        foreach ($products as $productId => $data) {
            for ($i = 0; $i < 4; $i++) {
                $variants[] = [
                    'product_id' => $productId,
                    'name'       => $names[$i],
                    'dimension'  => $data['dimensions'][$i],
                    'finishing'  => $finishings[$i],
                    'price'      => $data['prices'][$i],
                    'stock'      => $stocks[$i],
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        $this->db->table('product_variants')->insertBatch($variants);
    }
}