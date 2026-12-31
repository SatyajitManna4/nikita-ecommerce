<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\WishlistModel;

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
                [
                    'product_name'   => 'USB Type c cable',
                    'description'    => 'actual specs depend on the underlying protocol (USB 2.0, USB 3.2, USB4, or Thunderbolt) and whether the cable has an E-marker chip',
                    'price'          => 3299.00,
                    'stock_quantity' => 8,
                    'image'          => 'charger.jpg',
                ],
                [
                    'product_name'   => 'Apple iPhone 15 (128GB)',
                    'description'    => '6.1-inch Super Retina XDR display, A16 Bionic chip, and 48MP main camera.',
                    'price'          => 69900.00,
                    'stock_quantity' => 8,
                    'image'          => 'iphone.jpg',
                ],
                [
                    'product_name'   => 'cooling Fridge',
                    'description'    => 'A refrigerator is an insulated kitchen appliance that keeps food and drinks cold',
                    'price'          => 3299.00,
                    'stock_quantity' => 8,
                    'image'          => 'fridge.jpg',
                ],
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
                [
                    'product_name'   => 'USB Type c cable',
                    'description'    => 'actual specs depend on the underlying protocol (USB 2.0, USB 3.2, USB4, or Thunderbolt) and whether the cable has an E-marker chip',
                    'price'          => 3299.00,
                    'stock_quantity' => 8,
                    'image'          => 'charger.jpg',
                ],
                [
                    'product_name'   => 'Apple iPhone 15 (128GB)',
                    'description'    => '6.1-inch Super Retina XDR display, A16 Bionic chip, and 48MP main camera.',
                    'price'          => 69900.00,
                    'stock_quantity' => 8,
                    'image'          => 'iphone.jpg',
                ],
                [
                    'product_name'   => 'cooling Fridge',
                    'description'    => 'A refrigerator is an insulated kitchen appliance that keeps food and drinks cold',
                    'price'          => 3299.00,
                    'stock_quantity' => 8,
                    'image'          => 'fridge.jpg',
                ],
            ];
            $ProductModel->insertBatch($sampleProducts);
        }

        $data['products'] = $ProductModel->findAll();

        $cart = [];
        $wishlist = [];

        if (session()->get('isLoggedIn')) {
            $userId = session()->get('user_id');

            // Fetch logged-in user's cart
            $cartModel = new CartModel();
            $dbItems   = $cartModel->where('user_id', $userId)->findAll();
            foreach ($dbItems as $item) {
                $cart[$item['product_id']] = $item;
            }

            $wishlistModel = new WishlistModel();
            $wishlistRows  = $wishlistModel->where('user_id', $userId)->findAll();
            $wishlist      = array_column($wishlistRows, 'product_id');
        } else {
            $cart = session()->get('cart') ?? [];
        }

        $data['cart']      = $cart;
        $data['cartCount'] = array_sum(array_column($cart, 'quantity'));
        $data['wishlist']  = $wishlist;

        $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');

        return view('myView/home', $data);
    }
}
