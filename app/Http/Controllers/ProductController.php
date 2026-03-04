<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list()
    {
        $products = [
            ['name' => 'Iphone 15', 'price' => 25],
            ['name' => 'Samsung A54', 'price' => 8],
            ['name' => 'Macbook Pro', 'price' => 30],
            ['name' => 'Tai nghe Bluetooth', 'price' => 5],
        ];

        return view('products', compact('products'));
    }
}
