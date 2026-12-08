<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Catalog extends BaseController
{
    public function index(): string
    {
        $categories = (new CategoryModel())->orderBy('id', 'ASC')->findAll();
        $slugs      = array_column($categories, 'slug');

        // Kategori: hanya slug yang benar-benar ada yang diterima
        $categoryInput = $this->request->getGet('kategori');
        $category      = (is_string($categoryInput) && in_array($categoryInput, $slugs, true))
            ? $categoryInput
            : '';

        // Pencarian: teks biasa, maksimal 100 karakter
        $searchInput = $this->request->getGet('q');
        $search      = is_string($searchInput) ? mb_substr(trim($searchInput), 0, 100) : '';

        // Harga: hanya kunci rentang yang dikenal yang diterima
        $priceInput = $this->request->getGet('harga');
        $prices     = [];

        if (is_array($priceInput)) {
            $prices = array_values(array_intersect(
                array_keys(ProductModel::PRICE_RANGES),
                array_filter($priceInput, 'is_string')
            ));
        }

        $products = (new ProductModel())->getCatalog([
            'category' => $category,
            'search'   => $search,
            'prices'   => $prices,
        ]);

        return view('catalog/index', [
            'title'       => 'Katalog Produk',
            'categories'  => $categories,
            'products'    => $products,
            'priceRanges' => ProductModel::PRICE_RANGES,
            'current'     => [
                'kategori' => $category,
                'q'        => $search,
                'harga'    => $prices,
            ],
        ]);
    }

    public function show(string $slug = ''): string
    {
        $product = (new ProductModel())->getDetail($slug);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $variants = (new ProductVariantModel())
            ->where('product_id', $product['id'])
            ->where('is_active', 1)
            ->orderBy('price', 'ASC')
            ->findAll();

        $images = (new ProductImageModel())
            ->where('product_id', $product['id'])
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        // Galeri: gambar utama + gambar tambahan, hanya yang filenya ada, tanpa duplikat
        $gallery = [];
        $paths   = array_merge([$product['main_image']], array_column($images, 'image_path'));

        foreach ($paths as $path) {
            if (image_exists($path) && ! in_array($path, $gallery, true)) {
                $gallery[] = $path;
            }
        }

        return view('catalog/show', [
            'title'    => $product['name'],
            'product'  => $product,
            'variants' => $variants,
            'gallery'  => $gallery,
        ]);
    }
}