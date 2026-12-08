<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home/index', [
            'title'      => 'Beranda',
            'categories' => (new CategoryModel())->orderBy('id', 'ASC')->findAll(4),
            'featured'   => (new ProductModel())->getFeatured(4),
        ]);
    }
}