<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $categories = [
            ['id' => 1, 'name' => 'Lemari',       'slug' => 'lemari',       'image' => 'assets/img/categories/lemari.jpg',       'description' => 'Lemari pakaian dan penyimpanan dari kayu jati pilihan.',          'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Tempat Tidur', 'slug' => 'tempat-tidur', 'image' => 'assets/img/categories/tempat-tidur.jpg', 'description' => 'Tempat tidur kokoh dengan desain elegan dan ruang simpan.',         'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Meja',         'slug' => 'meja',         'image' => 'assets/img/categories/meja.jpg',         'description' => 'Meja makan, meja samping, dan meja untuk setiap sudut ruangan.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Kursi',        'slug' => 'kursi',        'image' => 'assets/img/categories/kursi.jpg',        'description' => 'Kursi makan dan kursi santai yang nyaman dan tahan lama.',        'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Nakas',        'slug' => 'nakas',        'image' => 'assets/img/categories/nakas.jpg',        'description' => 'Nakas jati untuk melengkapi kamar tidur.',                         'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('categories')->insertBatch($categories);
    }
}