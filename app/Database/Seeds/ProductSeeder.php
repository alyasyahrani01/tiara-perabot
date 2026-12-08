<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $material = "Kayu jati Grade A\nSambungan mortise & tenon\nCat water-based anti-jamur\nEngsel stainless steel";
        $estimate = "14-21 hari kerja\nNotifikasi tiap tahap\nBisa pantau status pesanan\nPengiriman dan pemasangan";
        $warranty = "Garansi struktur 2 tahun\nGaransi finishing 1 tahun\nServis di area Binjai-Medan\nKlaim mudah via WhatsApp";

        // [id, category_id, nama, slug, deskripsi, featured]
        $items = [
            [1,  1, 'Lemari Pakaian Jati Antique',        'lemari-pakaian-jati-antique',        'Lemari pakaian kayu jati dengan rak terbuka dan laci di bagian bawah. Cocok untuk kamar yang ingin tampil rapi dengan ruang simpan luas.', 1],
            [2,  1, 'Lemari Pakaian 3 Pintu Natural',     'lemari-pakaian-3-pintu-natural',     'Lemari tiga pintu dengan finishing natural yang hangat. Ruang gantung dan rak lipat tertata untuk kebutuhan keluarga.',               0],
            [3,  2, 'Tempat Tidur Jati Antique dengan Laci', 'tempat-tidur-jati-antique-dengan-laci', 'Tempat tidur kayu jati dengan headboard elegan dan laci penyimpanan luas di bagian bawah. Finishing kayu yang hangat menghadirkan suasana kamar yang tenang dan nyaman.', 1],
            [4,  2, 'Tempat Tidur Jati Minimalis',        'tempat-tidur-jati-minimalis',        'Tempat tidur bergaya minimalis dengan garis bersih dan rangka kokoh, membuat kamar terasa lebih luas.',                              0],
            [5,  3, 'Meja Samping Jati Bentuk S',         'meja-samping-jati-bentuk-s',         'Meja samping berbentuk S dengan dua tingkat penyimpanan. Pas untuk di samping sofa atau tempat tidur.',                             0],
            [6,  3, 'Set Meja Makan Oval Jati',           'set-meja-makan-oval-jati',           'Meja makan oval dari kayu jati solid dengan sudut membulat yang aman dan nyaman untuk keluarga.',                                    1],
            [7,  4, 'Kursi Makan Jati Minimalis',         'kursi-makan-jati-minimalis',         'Kursi makan jati dengan sandaran ergonomis dan rangka kuat. Serasi dengan berbagai ukuran meja makan.',                              0],
            [8,  4, 'Kursi Santai Jati Lengkung',         'kursi-santai-jati-lengkung',         'Kursi santai dengan bentuk lengkung yang empuk dan elegan, cocok untuk ruang tamu atau sudut baca.',                                 0],
            [9,  5, 'Nakas Jati Dua Laci',                'nakas-jati-dua-laci',                'Nakas dua laci dengan rel halus dan gagang kuningan. Tempat sempurna untuk lampu tidur dan barang pribadi.',                         0],
            [10, 5, 'Nakas Jati Rak Terbuka',             'nakas-jati-rak-terbuka',             'Nakas dengan rak terbuka dan satu laci. Ringkas, hangat, dan mudah dipadukan dengan gaya kamar apa pun.',                            1],
        ];

        $products = [];
        $images   = [];

        foreach ($items as [$id, $categoryId, $name, $slug, $description, $featured]) {
            $products[] = [
                'id'                  => $id,
                'category_id'         => $categoryId,
                'name'                => $name,
                'slug'                => $slug,
                'description'         => $description,
                'main_image'          => 'assets/img/products/' . $slug . '.jpg',
                'material'            => $material,
                'production_estimate' => $estimate,
                'warranty'            => $warranty,
                'is_featured'         => $featured,
                'is_active'           => 1,
                'created_at'          => $now,
                'updated_at'          => $now,
            ];

            for ($i = 1; $i <= 3; $i++) {
                $images[] = [
                    'product_id' => $id,
                    'image_path' => 'assets/img/products/' . $slug . '-' . $i . '.jpg',
                    'sort_order' => $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        $this->db->table('products')->insertBatch($products);
        $this->db->table('product_images')->insertBatch($images);
    }
}