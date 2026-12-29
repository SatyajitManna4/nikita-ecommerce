<?php

namespace App\Controllers;

use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index()
    {
        $data['cart'] = session()->get('cart') ?? [];
        return view('myView/cart', $data);
    }

    public function add()
    {
        $productId = $this->request->getPost('product_id');
        $quantity  = (int) ($this->request->getPost('quantity') ?? 1);

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product || $product['stock_quantity'] < 1) {
            return redirect()->back()->with('error', 'Product is unavailable.');
        }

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
        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove()
    {
        $productId = $this->request->getPost('product_id');
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->set('cart', $cart);
        }

        return redirect()->to('/cart')->with('success', 'Item removed from cart.');
    }
}
