<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - My Wishlist</title>
    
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
            max-width: 1200px;
            margin: 25px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 22px;
            color: #212121;
        }

        .btn-back {
            color: #2874f0;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-back:hover {
            text-decoration: underline;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            position: relative;
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }

        .remove-form {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 10;
        }

        .btn-remove {
            background-color: #fff5f5;
            border: 1px solid #ffcccc;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            font-size: 16px;
            color: #dc3545;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .btn-remove:hover {
            background-color: #dc3545;
            color: #ffffff;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 12px;
            background-color: #fafafa;
            border-radius: 4px;
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 8px;
            color: #212121;
        }

        .desc {
            font-size: 13px;
            color: #666666;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .price {
            font-size: 19px;
            margin-bottom: 6px;
            color: #212121;
        }

        .stock {
            font-size: 12px;
            color: #1a7f37;
            margin-bottom: 14px;
            display: block;
        }

        .out-stock {
            font-size: 12px;
            color: #cc0000;
            font-weight: bold;
            margin-bottom: 14px;
            display: block;
        }

        .btn-cart {
            width: 100%;
            background-color: #0059ff;
            color: #ffffff;
            border: none;
            padding: 11px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-cart:hover {
            background-color: #083372;
        }

        .btn-cart:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        .empty-box {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 40px 20px;
            text-align: center;
        }

        .empty-box p {
            font-size: 16px;
            color: #666666;
            margin-bottom: 16px;
        }

        .btn-shop {
            display: inline-block;
            background-color: #2874f0;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-shop:hover {
            background-color: #1b5bc4;
        }
        .qty-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            border: 1px solid #0062ff;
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
            padding: 9px 18px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }

        .qty-btn:hover:not(:disabled) {
            background-color: #083372;
        }

        .qty-btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        .qty-value {
            font-size: 15px;
            font-weight: bold;
            color: #212121;
            padding: 0 12px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">MyShop</a>

    <div class="nav-right">
        <a href="<?= base_url('/') ?>">Home</a>
        <a href="<?= base_url('cart') ?>">Cart <?= !empty($cartCount) ? esc($cartCount) : '' ?></a>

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

    <div class="page-header">
        <h2>My Wishlist (<?= count($products ?? []) ?>)</h2>
        <a href="<?= base_url('/') ?>" class="btn-back">&larr; Continue Shopping</a>
    </div>

    <?php if (!empty($products)): ?>
        <div class="grid">
            <?php foreach ($products as $product): ?>
                                <?php $inCartQty = $cart[$product['product_id']]['quantity'] ?? 0; ?>

                <div class="card">
                    <!-- Remove from Wishlist Button -->
                    <form action="<?= base_url('wishlist/toggle') ?>" method="post" class="remove-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                        <button type="submit" class="btn-remove" title="Remove from Wishlist">&#10005;</button>
                    </form>

                    <div>
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= base_url('Images/' . esc($product['image'])) ?>" alt="<?= esc($product['product_name']) ?>">
                        <?php endif; ?>

                        <h3><?= esc($product['product_name']) ?></h3>
                        <p class="desc"><?= esc($product['description'] ?? '') ?></p>
                    </div>

                    <div>
                        <p class="price"><strong>₹<?= number_format($product['price'], 2) ?></strong></p>

                        <?php if (($product['stock_quantity'] ?? 0) > 0): ?>
                            <span class="stock">In Stock (<?= esc($product['stock_quantity']) ?> left)</span>

                                <?php if ($inCartQty > 0): ?>
                                <div class="qty-control">
                                    <form action="<?= base_url('cart/update') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" class="qty-btn">-</button>
                                    </form>

                                    <span class="qty-value"><?= esc($inCartQty) ?></span>

                                    <form action="<?= base_url('cart/update') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="qty-btn" <?= ($inCartQty >= $product['stock_quantity']) ? 'disabled' : '' ?>>+</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <form action="<?= base_url('cart/add') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn-cart">ADD TO CART</button>
                                </form>
                            <?php endif; ?>

                        <?php else: ?>
                            <span class="out-stock">Out of Stock</span>
                            <button type="button" class="btn-cart" disabled>OUT OF STOCK</button>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-box">
            <p>Your wishlist is currently empty.</p>
            <a href="<?= base_url('/') ?>" class="btn-shop">Explore Products</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
