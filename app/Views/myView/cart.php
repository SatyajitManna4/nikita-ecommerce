<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Cart</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f3f6;
            color: #212121;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #2874f0;
            color: #ffffff;
            padding: 14px 30px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.12);
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #ffffff;
            text-decoration: none;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
        }

        .nav-right a:hover {
            text-decoration: underline;
        }

        .btn-login {
            background-color: #ffffff;
            color: #2874f0 !important;
            padding: 7px 20px;
            border-radius: 3px;
        }

        .btn-login:hover {
            background-color: #f0f5ff;
            text-decoration: none !important;
        }

        .btn-logout {
            background-color: #dc3545;
            padding: 7px 14px;
            border-radius: 3px;
        }

        .container {
            max-width: 1000px;
            margin: 25px auto;
            padding: 0 20px;
        }

        .alert-success {
            background-color: #e6ffed;
            border: 1px solid #99e6b3;
            color: #1a7f37;
            padding: 10px 15px;
            margin-bottom: 18px;
            border-radius: 4px;
            text-align: center;
            font-size: 14px;
        }

        .alert-error {
            background-color: #ffe6e6;
            border: 1px solid #ff9999;
            color: #cc0000;
            padding: 10px 15px;
            margin-bottom: 18px;
            border-radius: 4px;
            text-align: center;
            font-size: 14px;
        }

        .cart-box {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }

        .cart-box h2 {
            font-size: 20px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eeeeee;
            font-size: 15px;
            vertical-align: middle;
        }

        th {
            background-color: #fafafa;
            color: #666666;
            font-size: 13px;
            text-transform: uppercase;
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #ff9f00;
            border-radius: 4px;
            overflow: hidden;
            background-color: #fff8eb;
        }

        .qty-control form {
            margin: 0;
        }

        .qty-btn {
            background-color: #0059ff;
            color: #ffffff;
            border: none;
            padding: 6px 12px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }

        .qty-btn:hover:not(:disabled) {
            background-color: #083372;
        }

        .qty-btn:disabled {
            background-color: #ffd280;
            cursor: not-allowed;
        }

        .qty-value {
            font-size: 14px;
            font-weight: bold;
            color: #212121;
            padding: 0 12px;
        }

        .btn-remove {
            background-color: #ffffff;
            color: #cc0000;
            border: 1px solid #cc0000;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-remove:hover {
            background-color: #ffe6e6;
        }

        .cart-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 22px;
            padding-top: 16px;
        }

        .total-price {
            font-size: 20px;
            font-weight: bold;
            color: #212121;
        }

        .btn-checkout {
            background-color: #fb641b;
            color: #ffffff;
            text-decoration: none;
            padding: 13px 32px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 3px;
            letter-spacing: 0.5px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .btn-checkout:hover {
            background-color: #e55812;
        }

        .empty-cart {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-cart p {
            font-size: 17px;
            color: #666666;
            margin-bottom: 18px;
        }

        .btn-shop {
            display: inline-block;
            background-color: #2874f0;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 12px 15px;
                flex-wrap: wrap;
                gap: 10px;
            }

            th, td {
                padding: 10px 6px;
                font-size: 13px;
            }

            .qty-btn {
                padding: 5px 9px;
                font-size: 14px;
            }

            .qty-value {
                padding: 0 8px;
                font-size: 13px;
            }

            .cart-footer {
                flex-direction: column;
                gap: 14px;
                align-items: flex-end;
            }
        }
    </style>
</head>
<body>

<?php $cart = $cart ?? session()->get('cart') ?? []; ?>

<div class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">MyShop</a>

    <div class="nav-right">
        <a href="<?= base_url('/') ?>">Continue Shopping</a>

        <?php if (session()->get('isLoggedIn')): ?>
            <span>Hi, <?= esc(session()->get('username')) ?></span>
            <a href="<?= base_url('logout') ?>" class="btn-logout">Logout</a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>" class="btn-login">Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?= $this->include('partials/flash') ?>

    <div class="cart-box">
        <h2>My Cart</h2>

        <?php if (!empty($cart)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $grandTotal = 0; ?>
                    <?php foreach ($cart as $item): ?>
                        <?php
                            $subtotal = $item['price'] * $item['quantity'];
                            $grandTotal += $subtotal;
                        ?>
                        <tr>
                            <td><strong><?= esc($item['product_name']) ?></strong></td>
                            <td>₹<?= number_format($item['price'], 2) ?></td>
                            <td>
                                <div class="qty-control">
                                    <form action="<?= base_url('cart/update') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" class="qty-btn">-</button>
                                    </form>

                                    <span class="qty-value"><?= esc($item['quantity']) ?></span>

                                    <form action="<?= base_url('cart/update') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="qty-btn" <?= ($item['quantity'] >= ($item['stock_quantity'] ?? 0)) ? 'disabled' : '' ?>>+</button>
                                    </form>
                                </div>
                            </td>
                            <td><strong>₹<?= number_format($subtotal, 2) ?></strong></td>
                            <td>
                                <form action="<?= base_url('cart/remove') ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                    <button type="submit" class="btn-remove">Remove</button>
                                </form>
                            </td>    
                        </tr>
                     <?php endforeach; ?>   
                </tbody> 
            </table>  
            
            <div class="cart-footer">
                <div class="total-price">Total Amount: ₹<?= number_format($grandTotal, 2) ?></div>
                <a href="<?= base_url('order/checkout') ?>" class="btn-checkout">PLACE ORDER</a>
            </div>
 <?php else: ?>
            <div class="empty-cart">
                <p>Your cart is empty!</p>
                <a href="<?= base_url('/') ?>" class="btn-shop">Shop Now</a>
            </div>
        <?php endif; ?>   
    </div>       
</div>
</body>
</html>
