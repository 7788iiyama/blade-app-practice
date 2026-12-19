<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = collect([
            (object) [
                'name' => '名前1',
                'category' => 'カテゴリ1',
                'price' => 1000,
                'in_stock' => true
            ],
            (object) [
                'name' => '名前1',
                'category' => 'カテゴリ1',
                'price' => 1000,
                'in_stock' => true
            ],
            (object) [
                'name' => '名前1',
                'category' => 'カテゴリ1',
                'price' => 1000,
                'in_stock' => true
            ],
        ]);

        return view('products.index', [
            'products' => $products,
            'pageTitle' => 'テストyama',
            'lastUpdated' => now(),
        ]);
    }


}
