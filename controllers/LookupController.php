<?php
class LookupController
{
    public static function show(): void
    {
        global $pdo;
        $orders = [];
        $phone  = trim($_GET['phone'] ?? '');
        $number = (int)($_GET['order'] ?? 0);
        $model  = new OrderModel($pdo);
        if ($number > 0) {
            $one = $model->find($number);
            if ($one) { $one['items'] = $model->items($number); $orders = [$one]; }
        } elseif ($phone !== '') {
            $orders = $model->byPhone($phone);
            foreach ($orders as &$o) { $o['items'] = $model->items((int)$o['id']); }
            unset($o);
        }
        view('lookup', ['orders' => $orders, 'phone' => $phone, 'number' => $number, 'title' => 'My orders']);
    }

    public static function reorder(): void
    {
        global $pdo;
        $id = (int)($_POST['order_id'] ?? 0);
        $items = (new OrderModel($pdo))->items($id);
        $dishes = new DishModel($pdo);
        $_SESSION['cart'] = [];
        foreach ($items as $it) {
            $dish = $dishes->find((int)$it['dish_id']);
            if (!$dish || (int)$dish['quantity_remaining'] < 1) { continue; }
            $_SESSION['cart'][(int)$it['dish_id']] = [
                'id' => (int)$it['dish_id'], 'name' => $dish['name'],
                'price' => (float)$dish['price'], 'qty' => (int)$it['qty'],
            ];
        }
        redirect('checkout');
    }
}
