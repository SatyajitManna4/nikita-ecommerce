<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Login</title>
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

        .nav-right a:hover {
            text-decoration: underline;
        }

        .login-wrapper {
            max-width: 420px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .login-box {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 28px 24px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .login-box h2 {
            font-size: 22px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eeeeee;
            text-align: center;
        }

        .alert-success {
            background-color: #e6ffed;
            border: 1px solid #99e6b3;
            color: #1a7f37;
            padding: 10px 12px;
            margin-bottom: 16px;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
        }

        .alert-error {
            background-color: #ffe6e6;
            border: 1px solid #ff9999;
            color: #cc0000;
            padding: 10px 12px;
            margin-bottom: 16px;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #444444;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-size: 15px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2874f0;
        }

        .btn-submit {
            width: 100%;
            background-color: #fb641b;
            color: #ffffff;
            border: none;
            padding: 12px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 6px;
        }

        .btn-submit:hover {
            background-color: #e55812;
        }

        .signup-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #666666;
        }

        .signup-link a {
            color: #2874f0;
            text-decoration: none;
            font-weight: bold;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
           .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 42px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666666;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 0;
        }

        .toggle-password:hover {
            color: #2874f0;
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


<div class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">MyShop</a>
    <div class="nav-right">
        <a href="<?= base_url('/') ?>">Home</a>
    </div>
</div>

<div class="login-wrapper">
    <div class="login-box">
        <h2>Login to MyShop</h2>

       <?= $this->include('partials/flash') ?>

        <form action="<?= base_url('login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">email</label>
                <input type="email" id="email" name="email" placeholder="name@example.com"  required>
            </div>

          <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required>
                    <button type="button" class="toggle-password" data-target="password" aria-label="Show password" aria-pressed="false">
                        <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>


            <button type="submit" class="btn-submit">LOGIN</button>
        </form>

        <div class="signup-link">
            New to MyShop? <a href="<?= base_url('register') ?>">Create an account</a>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const eyeIcon = btn.querySelector('.icon-eye');
        const eyeOffIcon = btn.querySelector('.icon-eye-off');
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        eyeIcon.style.display = isHidden ? 'none' : 'block';
        eyeOffIcon.style.display = isHidden ? 'block' : 'none';
        btn.setAttribute('aria-pressed', String(isHidden));
        btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    });
});
</script>
</body>
</html>
