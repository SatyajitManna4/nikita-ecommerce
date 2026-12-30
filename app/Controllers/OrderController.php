<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class OrderController extends BaseController
{
    public function checkout()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login to place your order.');
        }

        $cartModel = new CartModel();
        $dbItems   = $cartModel->where('user_id', session()->get('user_id'))->findAll();

        if (empty($dbItems)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty.');
        }

        $cart = [];
        foreach ($dbItems as $item) {
            $cart[$item['product_id']] = $item;
        }

        return view('myView/checkout', ['cart' => $cart]);
    }

    public function placeOrder()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        $userId  = session()->get('user_id');
        $cartModel = new CartModel();
        $cart  = $cartModel->where('user_id', $userId)->findAll();

        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty.');
        }

        $address = trim((string) $this->request->getPost('shipping_address'));
        if ($address === '') {
            return redirect()->back()->withInput()->with('error', 'Please enter a shipping address.');
        }

        $orderModel   = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $productModel = new ProductModel();

        $grandTotal = 0;
        foreach ($cart as $item) {
            $productId = $item['product_id'];
            $product   = $productModel->find($productId);

            if (!$product) {
                return redirect()->to('/cart')->with(
                    'error',
                    'Product #' . esc($productId) . ' was not found in database. Please remove it and try again.'
                );
            }

            if ((int) $product['stock_quantity'] < (int) $item['quantity']) {
                return redirect()->to('/cart')->with(
                    'error',
                    'Only ' . (int) $product['stock_quantity'] . ' left in stock for ' . esc($product['product_name']) . '.'
                );
            }

            $grandTotal += $product['price'] * $item['quantity'];
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $orderId = $orderModel->insert([
            'user_id'          => $userId,
            'total_amount'     => $grandTotal,
            'shipping_address' => $address,
            'status'           => 'CONFIRMED',
        ]);

        if (!$orderId) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Could not create order. Please try again.');
        }

        foreach ($cart as $item) {
            $productId = $item['product_id'];
            $product   = $productModel->find($productId);

            $orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'price'      => $product['price'],
            ]);

            if ($product) {
                $newStock = max(0, (int) $product['stock_quantity'] - (int) $item['quantity']);
                $productModel->update($productId, ['stock_quantity' => $newStock]);
            }
        }

        $cartModel->where('user_id', $userId)->delete();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Could not place order. Please try again.');
        }

        return redirect()->to('/order/success/' . $orderId);
    }

    public function success($orderId)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->where('order_id', $orderId)
                            ->where('user_id', session()->get('user_id'))
                            ->first();
        if (!$order) {
            return redirect()->to('/');
        }

        return view('myView/order_success', ['order' => $order]);
    }
}
