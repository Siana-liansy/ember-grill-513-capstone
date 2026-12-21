<?php
class StaffController
{
    public static function login(): void
    {
        global $pdo;
        $error = take_flash('login_error');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = (new StaffModel($pdo))->attempt(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');
            if ($user) {
                $_SESSION['staff'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
                redirect('dashboard');
            }
            flash('login_error', 'Username or password is incorrect.');
            redirect('staff_login');
        }
        view('staff_login', ['error' => $error, 'title' => 'Staff login']);
    }

    public static function logout(): void
    {
        unset($_SESSION['staff']);
        redirect('home');
    }

    public static function inventory(): void
    {
        require_staff();
        global $pdo;
        $dishes = (new DishModel($pdo))->all();
        view('inventory', ['dishes' => $dishes, 'msg' => take_flash('stock'), 'title' => 'Inventory']);
    }

    public static function inventoryUpdate(): void
    {
        require_staff();
        global $pdo;
        $id  = (int)($_POST['dish_id'] ?? 0);
        $qty = max(0, (int)($_POST['qty'] ?? 0));
        (new DishModel($pdo))->setStock($id, $qty);
        flash('stock', 'Stock updated.');
        redirect('inventory');
    }

    public static function kitchen(): void
    {
        require_staff();
        global $pdo;
        $orders = (new OrderModel($pdo))->kitchen();
        foreach ($orders as &$o) { $o['dishes'] = (new OrderModel($pdo))->dishesFor((int)$o['id']); }
        unset($o);
        view('kitchen', ['orders' => $orders, 'msg' => take_flash('kmsg'), 'title' => 'Kitchen queue']);
    }

    public static function advance(): void
    {
        require_staff();
        global $pdo;
        $id  = (int)($_POST['order_id'] ?? 0);
        $to  = $_POST['to'] ?? '';
        $map = ['new' => 'preparing', 'preparing' => 'ready', 'ready' => 'served'];
        $order = (new OrderModel($pdo))->find($id);
        if (!$order) { redirect('kitchen'); }
        if (($map[$order['status']] ?? null) !== $to) {
            flash('kmsg', 'Illegal status jump: ' . h($order['status']) . ' cannot go straight to ' . h($to) . '.');
            redirect('kitchen');
        }
        // a served order is exactly one step forward
        (new OrderModel($pdo))->setStatus($id, $to);
        redirect('kitchen');
    }

    public static function orders(): void
    {
        require_staff();
        global $pdo;
        $orders = (new OrderModel($pdo))->all();
        view('orders', ['orders' => $orders, 'msg' => take_flash('omsg'), 'title' => 'Orders']);
    }

    public static function orderDetail(): void
    {
        require_staff();
        global $pdo;
        $id = (int)($_GET['id'] ?? 0);
        $model = new OrderModel($pdo);
        $order = $model->find($id);
        if (!$order) { redirect('orders'); }
        view('order_detail', [
            'order' => $order, 'items' => $model->items($id),
            'msg' => take_flash('omsg'), 'title' => 'Order #' . $id,
        ]);
    }

    public static function cancel(): void
    {
        require_staff();
        global $pdo;
        $id = (int)($_POST['order_id'] ?? 0);
        $model = new OrderModel($pdo);
        $order = $model->find($id);
        if (!$order) { redirect('orders'); }
        if (!in_array($order['status'], ['new', 'preparing'], true)) {
            flash('omsg', 'Only new or preparing orders can be cancelled.');
            redirect('order_detail', ['id' => $id]);
        }
        $model->setStatus($id, 'cancelled');
        $dishes = new DishModel($pdo);
        foreach ($model->items($id) as $it) {
            $dishes->giveStock((int)$it['dish_id'], (int)$it['qty']);
        }
        flash('omsg', 'Order #' . $id . ' cancelled and stock restored.');
        redirect('order_detail', ['id' => $id]);
    }

    public static function dashboard(): void
    {
        require_staff();
        global $pdo;
        $model = new OrderModel($pdo);
        view('dashboard', [
            'total' => $model->revenue(),
            'days'  => $model->lastSevenDays(),
            'top'   => $model->topFive(),
            'recent'=> $model->recentTen(),
            'title' => 'Revenue dashboard',
        ]);
    }
}
