<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id', 'name', 'slug', 'description', 'main_image',
        'material', 'production_estimate', 'warranty', 'is_featured', 'is_active',
    ];

    /**
     * Rentang harga katalog: kunci => [label, kondisi SQL].
     * Kondisi SQL berisi angka tetap (bukan input pengguna), jadi aman.
     * Batas dibuat tidak tumpang tindih.
     */
    public const PRICE_RANGES = [
        'lt2' => ['Di bawah Rp 2.000.000',      'MIN(v.price) < 2000000'],
        '2-4' => ['Rp 2.000.000 – 4.000.000',   'MIN(v.price) >= 2000000 AND MIN(v.price) <= 4000000'],
        '4-6' => ['Rp 4.000.000 – 6.000.000',   'MIN(v.price) > 4000000 AND MIN(v.price) <= 6000000'],
        'gt6' => ['Di atas Rp 6.000.000',       'MIN(v.price) > 6000000'],
    ];

    /**
     * Daftar produk untuk katalog.
     *
     * @param array $filters ['category' => slug, 'search' => teks, 'prices' => [kunci rentang]]
     */
    public function getCatalog(array $filters = []): array
    {
        $builder = $this->listingBuilder();

        if (! empty($filters['category'])) {
            $builder->where('c.slug', $filters['category']);
        }

        if (! empty($filters['search'])) {
            $builder->groupStart()
                ->like('p.name', $filters['search'])
                ->orLike('p.description', $filters['search'])
                ->orLike('c.name', $filters['search'])
                ->groupEnd();
        }

        if (! empty($filters['prices'])) {
            $conditions = [];

            foreach ($filters['prices'] as $key) {
                if (isset(self::PRICE_RANGES[$key])) {
                    $conditions[] = '(' . self::PRICE_RANGES[$key][1] . ')';
                }
            }

            if ($conditions !== []) {
                $builder->having(implode(' OR ', $conditions), null, false);
            }
        }

        return $builder->orderBy('p.id', 'ASC')->get()->getResultArray();
    }

    /** Produk unggulan untuk Beranda. */
    public function getFeatured(int $limit = 4): array
    {
        return $this->listingBuilder()
            ->where('p.is_featured', 1)
            ->orderBy('p.id', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /** Detail satu produk aktif berdasarkan slug (null jika tidak ada). */
    public function getDetail(string $slug): ?array
    {
        $row = $this->db->table('products p')
            ->select('p.*, c.name AS category_name, c.slug AS category_slug')
            ->join('categories c', 'c.id = p.category_id', 'inner')
            ->where('p.slug', $slug)
            ->where('p.is_active', 1)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * Query dasar daftar produk:
     * produk aktif + nama kategori + harga termurah dari varian aktif.
     */
    private function listingBuilder()
    {
        return $this->db->table('products p')
            ->select('p.id, p.name, p.slug, p.main_image, c.name AS category_name, c.slug AS category_slug, MIN(v.price) AS min_price')
            ->join('categories c', 'c.id = p.category_id', 'inner')
            ->join('product_variants v', 'v.product_id = p.id AND v.is_active = 1', 'inner')
            ->where('p.is_active', 1)
            ->groupBy('p.id, p.name, p.slug, p.main_image, c.name, c.slug');
    }
}