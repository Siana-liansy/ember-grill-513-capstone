<?php
class CartController
{
    public static function show(): void
    {
        view('cart', ['cart' => $_SESSION['cart'] ?? [], 'title' => 'Your cart']);
    }

    public static function add(): void
    {
        global $pdo;
        $id  = (int)($_POST['dish_id'] ?? 0);
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        $dish = (new DishModel($pdo))->find($id);
        if (!$dish) { redirect('menu'); }
        if ((int)$dish['quantity_remaining'] < 1) {
            flash('cart_error', $dish['name'] . ' is sold out.');
            redirect('menu');
        }
        $line = $_SESSION['cart'][$id] ?? ['id' => $id, 'name' => $dish['name'], 'price' => (float)$dish['price'], 'qty' => 0];
        $newQty = $line['qty'] + $qty;
        if ($newQty > (int)$dish['quantity_remaining']) {
            $newQty = (int)$dish['quantity_remaining'];
            flash('cart_error', 'Only ' . $newQty . ' of ' . $dish['name'] . ' left in stock.');
        }
        $line['qty'] = $newQty;
        $line['price'] = (float)$dish['price'];
        $_SESSION['cart'][$id] = $line;
        redirect('cart');
    }

    public static function update(): void
    {
        $id  = (int)($_POST['dish_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 0);
        if (isset($_SESSION['cart'][$id])) {
            if ($qty <= 0) { unset($_SESSION['cart'][$id]); }
            else { $_SESSION['cart'][$id]['qty'] = $qty; }
        }
        redirect('cart');
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
        redirect('cart');
    }
}
