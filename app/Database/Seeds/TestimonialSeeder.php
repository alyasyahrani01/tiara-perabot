<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $testimonials = [
            [
                'user_id'      => 3,
                'order_id'     => null,
                'product_id'   => 2,
                'rating'       => 5,
                'comment'      => 'Lemarinya persis seperti yang dibayangkan! Kualitasnya jauh di atas ekspektasi untuk harga segini. Proses pemesanan juga sangat mudah.',
                'location'     => 'Kamar kos, Jakarta',
                'is_published' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 4,
                'order_id'     => null,
                'product_id'   => 9,
                'rating'       => 5,
                'comment'      => 'Nakasnya cantik banget, warnanya pas dengan kamarku. Lacinya halus dan kokoh, tidak seret sama sekali. Pengirimannya juga cepat dan aman.',
                'location'     => 'Apartemen, Surabaya',
                'is_published' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 5,
                'order_id'     => null,
                'product_id'   => 8,
                'rating'       => 5,
                'comment'      => 'Kursi santainya empuk dan bentuknya unik, semua tamu yang datang selalu bertanya belinya di mana. Pengerjaannya rapi dan sesuai dengan foto.',
                'location'     => 'Ruang tamu, Bandung',
                'is_published' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 6,
                'order_id'     => null,
                'product_id'   => 6,
                'rating'       => 5,
                'comment'      => 'Meja makan ovalnya luas dan kuat, dipakai buat WFH seharian pun aman. Finishing kayunya halus dan rapi.',
                'location'     => 'Home office, Yogyakarta',
                'is_published' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 7,
                'order_id'     => null,
                'product_id'   => 3,
                'rating'       => 5,
                'comment'      => 'Tempat tidurnya kokoh dan tidak berderit sedikit pun. Finishing kayunya halus dan terlihat mewah. Timnya juga sigap menjawab pertanyaan lewat WhatsApp.',
                'location'     => 'Kamar utama, Medan',
                'is_published' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 8,
                'order_id'     => null,
                'product_id'   => 4,
                'rating'       => 5,
                'comment'      => 'Tempat tidur minimalisnya bikin kamar terasa lebih luas dan hangat. Detail kayunya rapi, hasilnya malah lebih bagus dari yang di foto.',
                'location'     => 'Kamar tidur, Semarang',
                'is_published' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        $this->db->table('testimonials')->insertBatch($testimonials);
    }
}