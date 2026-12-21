<?php
class CustomerController
{
    public static function login(): void
    {
        global $pdo;
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $user  = filter_var($email, FILTER_VALIDATE_EMAIL)
                   ? (new UserModel($pdo))->attempt($email, $pass) : null;
            if ($user) {
                $_SESSION['customer'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
                redirect('menusql');
            }
            $error = 'Email or password is incorrect.';
        }
        view('customer_login', ['error' => $error, 'title' => 'Customer login']);
    }

    public static function register(): void
    {
        global $pdo;
        $error = '';
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'name'  => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => preg_replace('/[^0-9 +]/', '', $_POST['phone'] ?? ''),
            ];
            $pass  = $_POST['password'] ?? '';
            $pass2 = $_POST['password2'] ?? '';
            $model = new UserModel($pdo);

            if ($old['name'] === '') {
                $error = 'Please enter your name.';
            } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen(preg_replace('/\D/', '', $old['phone'])) < 8) {
                $error = 'Please enter a valid Australian phone number (at least 8 digits).';
            } elseif (strlen($pass) < 8) {
                $error = 'Password must be at least 8 characters.';
            } elseif ($pass !== $pass2) {
                $error = 'The two passwords do not match.';
            } elseif ($model->exists($old['email'])) {
                $error = 'That email is already registered - please log in.';
            } else {
                $model->register($old['name'], $old['email'], $old['phone'], $pass);
                $_SESSION['customer'] = ['id' => 0, 'name' => $old['name'], 'email' => $old['email']];
                redirect('menusql');
            }
        }
        view('register', ['error' => $error, 'old' => $old, 'title' => 'Create an account']);
    }

    public static function logout(): void
    {
        unset($_SESSION['customer']);
        redirect('home');
    }
}
