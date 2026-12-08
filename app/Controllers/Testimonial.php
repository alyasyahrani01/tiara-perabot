<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Testimonial extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        // Ulasan yang dipublikasikan, terbaru di atas
        $reviews = $db->table('testimonials t')
            ->select('t.id, t.rating, t.comment, t.location, t.created_at, u.name AS user_name, p.name AS product_name, p.slug AS product_slug')
            ->join('users u', 'u.id = t.user_id', 'inner')
            ->join('products p', 'p.id = t.product_id', 'left')
            ->where('t.is_published', 1)
            ->orderBy('t.id', 'DESC')
            ->limit(12)
            ->get()
            ->getResultArray();

        // Ringkasan rating
        $stats = $db->table('testimonials')
            ->select('COUNT(*) AS total, AVG(rating) AS average')
            ->where('is_published', 1)
            ->get()
            ->getRowArray();

        // "Hasil Kerja": 6 produk dari katalog
        $works = array_slice((new ProductModel())->getCatalog(), 0, 6);

        return view('testimonials/index', [
            'title'   => 'Testimoni Pelanggan',
            'reviews' => $reviews,
            'total'   => (int) ($stats['total'] ?? 0),
            'average' => (float) ($stats['average'] ?? 0),
            'works'   => $works,
        ]);
    }
}