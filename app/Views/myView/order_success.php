<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Order Confirmed</title>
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.12);
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #ffffff;
            text-decoration: none;
        }

        .nav-right a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .success-box {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 36px 28px;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .success-box h2 {
            color: #1a7f37;
            font-size: 24px;
            margin-bottom: 14px;
        }

        .success-box p {
            font-size: 15px;
            color: #555555;
            margin-bottom: 10px;
        }

        .btn-home {
            display: inline-block;
            margin-top: 20px;
            background-color: #2874f0;
            color: #ffffff;
            text-decoration: none;
            padding: 11px 26px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-home:hover {
            background-color: #1b63d6;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">MyShop</a>
    <div class="nav-right">
        <a href="<?= base_url('/') ?>">Home</a>
    </div>
</div>

<div class="container">
    <div class="success-box">
        <h2>Order Placed Successfully!</h2>
        <p><strong>Order ID:</strong> #<?= esc($order['order_id']) ?></p>
        <p><strong>Total Paid:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
        <p><strong>Status:</strong> <?= esc($order['status']) ?></p>
        <p><strong>Delivery Address:</strong> <?= esc($order['shipping_address']) ?></p>
        <a href="<?= base_url('/') ?>" class="btn-home">Continue Shopping</a>
    </div>
</div>

</body>
</html>
