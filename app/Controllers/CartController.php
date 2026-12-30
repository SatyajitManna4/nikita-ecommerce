<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
   public function index()
{
    $productModel = new ProductModel();
    $cart = [];

    if (session()->get('isLoggedIn')) {
        $cartModel = new CartModel();
        $dbItems = $cartModel->where('user_id', session()->get('user_id'))->findAll();
        foreach ($dbItems as $item) {
            $product = $productModel->find($item['product_id']);
            $item['stock_quantity'] = $product['stock_quantity'] ?? 0;
            $cart[$item['product_id']] = $item;
        }
    } else {
        $sessionCart = session()->get('cart') ?? [];
        foreach ($sessionCart as $productId => $item) {
            $product = $productModel->find($productId);
            $item['stock_quantity'] = $product['stock_quantity'] ?? 0;
            $cart[$productId] = $item;
        }
    }

    $data['cart'] = $cart;
    return view('myView/cart', $data);
}


    public function add()
    {
        $productId = $this->request->getPost('product_id');
        $quantity  = (int) ($this->request->getPost('quantity') ?? 1);

        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if (!$product || $product['stock_quantity'] < 1) {
            return redirect()->back()->with('error', 'Product is unavailable.');
        }

        if (session()->get('isLoggedIn')) {
            $cartModel = new CartModel();
            $userId    = session()->get('user_id');

            $existingItem = $cartModel->where('user_id', $userId)
                                      ->where('product_id', $productId)
                                      ->first();

            if ($existingItem) {
                $cartModel->update($existingItem['cart_id'], [
                    'quantity' => $existingItem['quantity'] + $quantity,
                ]);
            } else {
                $cartModel->insert([
                    'user_id'      => $userId,
                    'product_id'   => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'price'        => $product['price'],
                    'quantity'     => $quantity,
                ]);
            }
        } else {
            $cart = session()->get('cart') ?? [];

            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] += $quantity;
            } else {
                $cart[$productId] = [
                    'product_id'   => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'price'        => $product['price'],
                    'quantity'     => $quantity,
                ];
            }

            session()->set('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(){
    $productId = $this->request->getPost('product_id');
    $action    = $this->request->getPost('action'); 

    $productModel = new ProductModel();
    $product      = $productModel->find($productId);

    if (!$product) {
        return redirect()->back()->with('error', 'Product not found.');
    }

    if (session()->get('isLoggedIn')) {
        $cartModel    = new CartModel();
        $userId       = session()->get('user_id');
        $existingItem = $cartModel->where('user_id', $userId)
                                  ->where('product_id', $productId)
                                  ->first();

        if ($existingItem) {
            $newQty = ($action === 'increase')
                ? $existingItem['quantity'] + 1
                : $existingItem['quantity'] - 1;

            if ($newQty <= 0) {
                $cartModel->delete($existingItem['cart_id']);
            } elseif ($newQty > $product['stock_quantity']) {
                return redirect()->back()->with('error', 'Maximum available stock reached.');
            } else {
                $cartModel->update($existingItem['cart_id'], ['quantity' => $newQty]);
            }
        }
    } else {
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            $newQty = ($action === 'increase')
                ? $cart[$productId]['quantity'] + 1
                : $cart[$productId]['quantity'] - 1;

            if ($newQty <= 0) {
                unset($cart[$productId]);
            } elseif ($newQty > $product['stock_quantity']) {
                return redirect()->back()->with('error', 'Maximum available stock reached.');
            } else {
                $cart[$productId]['quantity'] = $newQty;
            }

            session()->set('cart', $cart);
        }
    }

    return redirect()->back();
}


    public function remove()
    {
        $productId = $this->request->getPost('product_id');

        if (session()->get('isLoggedIn')) {
            $cartModel = new CartModel();
            $userId    = session()->get('user_id');

            $cartModel->where('user_id', $userId)
                      ->where('product_id', $productId)
                      ->delete();
        } else {
            $cart = session()->get('cart') ?? [];

            if (isset($cart[$productId])) {
                unset($cart[$productId]);
                session()->set('cart', $cart);
            }
        }

        return redirect()->to('/cart')->with('success', 'Item removed from cart.');
    }
}
