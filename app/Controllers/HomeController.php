<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $ProductModel = new ProductModel();

        if ($ProductModel->countAllResults() === 0) {
            $sampleProducts = [
                [
                    'product_name'   => 'Wireless Bluetooth Headphones',
                    'description'    => 'Over-ear noise-cancelling headphones with 30-hour battery life.',
                    'price'          => 2499.00,
                    'stock_quantity' => 15,
                    'image'          => 'headphones.jpg',
                ],
                [
                    'product_name'   => 'Smart Fitness Watch',
                    'description'    => 'Water-resistant smartwatch with heart-rate and step tracking.',
                    'price'          => 3999,
                    'stock_quantity' => 10,
                    'image'          => 'smartwatch.jpg',
                ],
                [
                    'product_name'   => 'Mechanical Gaming Keyboard',
                    'description'    => 'RGB backlit compact keyboard with tactile switches.',
                    'price'          => 3299.00,
                    'stock_quantity' => 8,
                    'image'          => 'keyboard.jpg',
                ],
            ];
            $ProductModel->insertBatch($sampleProducts);
        }

        $data['products'] = $ProductModel->findAll();
        $cart = session()->get('cart') ?? [];
        $data['cartCount'] = array_sum(array_column($cart, 'quantity'));

        return view('myView/home', $data);
    }
}
