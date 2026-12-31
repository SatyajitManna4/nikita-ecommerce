<?php

namespace App\Controllers;
use App\Models\UserModel;
use App\Models\CartModel;

class AuthController extends BaseController
{
    public function loginForm()
{
    if (session()->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    $this->response
        ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    

    return view('myView/login');
}

  public function authenticate()
{
    $session = session();
    $userModel = new UserModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $userModel->where('email', $email)->first();

    if (!$user || !password_verify($password, $user['password'])) {
        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    $session->set([
        'user_id'    => $user['user_id'],
        'username'   => $user['username'],
        'email'      => $user['email'],
        'isLoggedIn' => true,
    ]);

    $sessionCart = $session->get('cart') ?? [];

    if (!empty($sessionCart)) {
        $cartModel = new CartModel();

        foreach ($sessionCart as $item) {
            $existingItem = $cartModel->where('user_id', $user['user_id'])
                                      ->where('product_id', $item['product_id'])
                                      ->first();

            if ($existingItem) {
                $cartModel->update($existingItem['cart_id'], [
                    'quantity' => $existingItem['quantity'] + $item['quantity'],
                ]);
            } else {
                $cartModel->insert([
                    'user_id'      => $user['user_id'],
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                ]);
            }
        }
        $session->remove('cart');
session()->remove('wishlist');

        return redirect()->to('/cart')->with('success', 'Welcome back, ' . $user['username'] . '!');
    }
    return redirect()->to('/')->with('success', 'Logged in successfully!');
}


  public function logout()
{
    session()->remove(['user_id', 'username', 'email', 'isLoggedIn']);
    return redirect()->to('/login')->with('success', 'You have been logged out.');
}


        public function registerForm()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('myView/register');
    }

    public function register()
    {
      $rules = [
    'username'         => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
    'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
    'phone_no'         => 'required|max_length[10]|is_unique[users.phone_no]',
    'password'         => 'required|min_length[6]',
    'confirm_password' => 'required|matches[password]',
];

if (!$this->validate($rules)) {
    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
}

$userModel = new UserModel();
$userModel->save([
    'username' => $this->request->getPost('username'),
    'email'    => $this->request->getPost('email'),
    'phone_no' => $this->request->getPost('phone_no'),
    'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
]);
        return redirect()->to('/login')->with('success', 'Account created! Please login.');
    }
    

}
