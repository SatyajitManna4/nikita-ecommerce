<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel;
use App\Models\WishlistModel;

class WishlistController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            session()->setFlashdata('error', 'Please login to view your wishlist.');
            return redirect()->to(base_url('login'));
        }

        $userId = session()->get('user_id');

        // Fetch product IDs from the wishlists table for this user
        $wishlistModel = new WishlistModel();
        $wishlistRows  = $wishlistModel->where('user_id', $userId)->findAll();
        $wishlistIds   = array_column($wishlistRows, 'product_id');

        $products = [];
        if (!empty($wishlistIds)) {
            $productModel = new ProductModel();
            $products = $productModel->whereIn('product_id', $wishlistIds)->findAll();
        }

        // Fetch logged-in user's cart items indexed by product_id
        $cartModel = new CartModel();
        $cartItems = $cartModel->where('user_id', $userId)->findAll();

        $cart = [];
        $cartCount = 0;

        foreach ($cartItems as $item) {
            $cart[$item['product_id']] = $item;
            $cartCount += (int) $item['quantity'];
        }

        return view('myView/wishlist', [
            'products'  => $products,
            'wishlist'  => $wishlistIds,
            'cart'      => $cart,
            'cartCount' => $cartCount,
        ]);
    }

    public function toggle()
    {
        if (!session()->get('isLoggedIn')) {
            session()->setFlashdata('error', 'Please login to add products to your wishlist.');
            return redirect()->to(base_url('login'));
        }

        $userId    = session()->get('user_id');
        $productId = (int) $this->request->getPost('product_id');

        if ($productId > 0) {
            $wishlistModel = new WishlistModel();

            // Check if the product is already in the user's wishlist
            $existing = $wishlistModel
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                // Soft-delete from wishlists table
                $wishlistModel->delete($existing['wishlist_id']);
                session()->setFlashdata('success', 'Removed from wishlist.');
            } else {
                // Insert into wishlists table
                $wishlistModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                ]);
                session()->setFlashdata('success', 'Added to wishlist.');
            }
        }

        return redirect()->back();
    }
}
