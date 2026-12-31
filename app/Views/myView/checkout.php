<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Checkout</title>
    <style>
        * { box-sizing: border-box; 
        margin: 0;
         padding: 0;
         }

        body { font-family: Arial, sans-serif; background-color: #f1f3f6; color: #212121; }

        .navbar {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            background-color: #2874f0;
             color: #ffffff; padding: 14px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.12);
        }
        .brand { font-size: 22px; 
        font-weight: bold;
         color: #ffffff; 
         text-decoration: none;
         }
        .nav-right { display: flex;
         align-items: center; 
         gap: 20px; }

        .nav-right a { color: #ffffff; 
        text-decoration: none; 
        font-weight: bold;
         font-size: 15px;
         }

        .container { max-width: 850px;
         margin: 30px auto; 
         padding: 0 20px;
         }
        .alert-error {
            background-color: #ffe6e6; 
            border: 1px solid #ff9999; 
            color: #cc0000;
            padding: 10px 15px;
             margin-bottom: 18px; 
             border-radius: 4px; 
             text-align: center;
        }
        .box {
            background-color: #ffffff;
             border: 1px solid #e0e0e0; 
             border-radius: 6px;
            padding: 24px;
             margin-bottom: 20px; 
             box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }
        .box h2 { font-size: 19px; 
        margin-bottom: 16px; 
        padding-bottom: 10px;
         border-bottom: 1px solid #eeeeee; }

        .summary-row {
            display: flex;
             justify-content: space-between; 
             padding: 10px 0;
            border-bottom: 1px solid #f0f0f0; 
            font-size: 15px;
        }
        .summary-total {
            display: flex; 
            justify-content: space-between; padding-top: 14px;
            font-size: 18px;
             font-weight: bold;
        }
        label { display: block; 
        font-weight: bold;
         margin-bottom: 8px;
          font-size: 14px; 
          color: #444444;
         }
        textarea {
            width: 100%; 
            padding: 10px 12px;
             border: 1px solid #cccccc;
              border-radius: 4px;
            font-family: Arial, sans-serif; 
            font-size: 15px; 
            min-height: 90px;
             margin-bottom: 16px;
        }
        textarea:focus { outline: none; 
        border-color: #2874f0;
     }
        .btn-confirm {
            width: 100%; 
            background-color: #0059ff; 
            color: #ffffff; border: none;
            padding: 14px; 
            font-size: 16px;
             font-weight: bold;
              border-radius: 4px; 
              cursor: pointer;
        }
        .btn-confirm:hover { background-color: #083372; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">MyShop</a>
    <div class="nav-right">
        <a href="<?= base_url('cart') ?>">Back to Cart</a>
        <span>Hi, <?= esc(session()->get('username')) ?></span>
    </div>
</div>

<div class="container">
   <?= $this->include('partials/flash') ?>

    <div class="box">
        <h2>Order Summary</h2>
        <?php $grandTotal = 0; ?>
        <?php foreach ($cart as $item): ?>
            <?php $subtotal = $item['price']*$item['quantity']; $grandTotal += $subtotal; ?>
            <div class="summary-row">
                <span><?= esc($item['product_name']) ?> × <?= esc($item['quantity']) ?></span>
                <span>₹<?= number_format($subtotal, 2) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="summary-total">
            <span>Total Payable</span>
            <span>₹<?= number_format($grandTotal, 2) ?></span>
        </div>
    </div>

    <div class="box">
        <h2>Delivery Details</h2>
        <form action="<?= base_url('order/place') ?>" method="POST">
            <?= csrf_field() ?>
            <label for="shipping_address">Shipping Address</label>
            <textarea id="shipping_address" name="shipping_address" placeholder="Enter full delivery address..." required><?= esc(old('shipping_address')) ?></textarea>
            <button type="submit" class="btn-confirm">CONFIRM ORDER</button>
        </form>
    </div>
</div>

</body>
</html>
