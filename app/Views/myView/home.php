<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Home</title>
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

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            position: relative; /* Added for top-right heart placement */
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .wishlist-form {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 10;
        }
        .btn-wishlist {
    background-color: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 50%;
    width: 40px;           
    height: 40px;          
    font-size: 22px;       
    line-height: 1;
    color: #878787;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;            
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.12);
    transition: transform 0.15s ease, color 0.15s ease, background-color 0.15s ease;
}

      .wishlist-nav {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 24px !important;
    line-height: 1;
    padding: 4px 6px;
    text-decoration: none !important;
    transition: transform 0.15s ease;
}

.wishlist-nav:hover {
    transform: scale(1.4);
}

.wishlist-badge {
    position: absolute;
    top: -4px;
    right: -6px;
    background-color: #ff4343;
    color: #ffffff;
    font-size: 11px;
    font-weight: bold;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid #2874f0;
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
            letter-spacing: 0.5px;
        }

        .btn-cart:hover {
            background-color: #083372;
        }

        .btn-cart:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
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

        @media (max-width: 600px) {
            .navbar {
                padding: 12px 15px;
                flex-wrap: wrap;
                gap: 10px;
            }
        }
    </style>
    
</head>
<body>
        <script>
window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

<?php
    $wishlist = $wishlist ?? session()->get('wishlist') ?? [];
    $wishlistCount = count($wishlist);
?>

<div class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">MyShop</a>

    <div class="nav-right">

        <a href="<?= base_url('wishlist') ?>" class="wishlist-nav" title="My Wishlist">
    &#9829;
    <?php if ($wishlistCount > 0): ?>
        <span class="wishlist-badge"><?= esc($wishlistCount) ?></span>
    <?php endif; ?>
</a>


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

    <?php if (!empty($products)): ?>
        <div class="grid">
            <?php foreach ($products as $product): ?>
                <?php $inCartQty = $cart[$product['product_id']]['quantity'] ?? 0; 
                $isWishlisted = in_array($product['product_id'], $wishlist);
                ?>

                <div class="card">

                    <form action="<?= base_url('wishlist/toggle') ?>" method="post" class="wishlist-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                        <button type="submit" class="btn-wishlist <?= $isWishlisted ? 'active' : '' ?>" title="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>">
                            <?= $isWishlisted ? '&#9829;' : '&#9825;' ?>
                        </button>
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
        <p>No products available.</p>
    <?php endif; ?>
</div>

</body>
</html>
