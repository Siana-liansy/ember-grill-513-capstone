<?php
class CheckoutController
{
    public static function show(): void
    {
        if (empty($_SESSION['cart'])) { redirect('menu'); }
        view('checkout', ['cart' => $_SESSION['cart'], 'error' => take_flash('checkout_error'), 'title' => 'Checkout']);
    }

    public static function store(): void
    {
        global $pdo;
        if (empty($_SESSION['cart'])) { redirect('menu'); }
        $name  = trim($_POST['name'] ?? '');
        $phone = preg_replace('/[^0-9 +]/', '', $_POST['phone'] ?? '');
        $type  = ($_POST['order_type'] ?? 'pickup') === 'delivery' ? 'delivery' : 'pickup';
        $addr  = trim($_POST['address'] ?? '');
        if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 8) {
            flash('checkout_error', 'A name and a valid phone number are required.');
            redirect('checkout');
        }
        if ($type === 'delivery' && $addr === '') {
            flash('checkout_error', 'A delivery address is required for delivery orders.');
            redirect('checkout');
        }
        $lines = [];
        foreach ($_SESSION['cart'] as $id => $line) { $lines[] = $line; }

        $dishModel = new DishModel($pdo);
        foreach ($lines as $l) {
            if (!$dishModel->takeStock((int)$l['id'], (int)$l['qty'])) {
                flash('checkout_error', $l['name'] . ' sold out while you were checking out.');
                redirect('cart');
            }
        }
        $orderId = (new OrderModel($pdo))->create(
            ['name' => $name, 'phone' => $phone, 'type' => $type, 'address' => $addr],
            $lines
        );
        $_SESSION['last_order'] = $orderId;
        unset($_SESSION['cart']);
        redirect('confirm', ['id' => $orderId]);
    }

    public static function confirm(): void
    {
        global $pdo;
        $id = (int)($_GET['id'] ?? 0);
        $model = new OrderModel($pdo);
        $order = $model->find($id);
        if (!$order) { redirect('home'); }
        view('confirm', ['order' => $order, 'items' => $model->items($id), 'title' => 'Order confirmed']);
    }

    public static function payment(): void
    {
        global $pdo;
        $id = (int)($_GET['id'] ?? ($_SESSION['last_order'] ?? 0));
        $order = (new OrderModel($pdo))->find($id);
        if (!$order) { redirect('home'); }
        view('payment', ['order' => $order, 'title' => 'Payment']);
    }

    public static function thankyou(): void
    {
        global $pdo;
        $id = (int)($_GET['id'] ?? 0);
        $order = (new OrderModel($pdo))->find($id);
        if (!$order) { redirect('home'); }
        view('thankyou', ['order' => $order, 'title' => 'Thank you']);
    }
}
