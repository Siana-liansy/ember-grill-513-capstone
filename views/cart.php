<?php require __DIR__ . '/header.php'; ?>
<h2>Your cart</h2>
<?php if ($e = take_flash('cart_error')): ?><p class="alert"><?= h($e) ?></p><?php endif; ?>
<?php if (empty($cart)): ?>
    <p>Your cart is empty. <a href="<?= url('menu') ?>">Browse the menu</a>.</p>
<?php else: ?>
<table class="table">
    <tr><th>Dish</th><th>Price</th><th>Qty</th><th>Line total</th><th></th></tr>
    <?php $total = 0; foreach ($cart as $id => $l): $line = $l['price'] * $l['qty']; $total += $line; ?>
    <tr>
        <td><?= h($l['name']) ?></td>
        <td><?= money($l['price']) ?></td>
        <td>
            <form method="post" action="<?= url('cart_update') ?>" class="inline">
                <input type="hidden" name="dish_id" value="<?= (int)$id ?>">
                <input type="number" name="qty" min="0" value="<?= (int)$l['qty'] ?>" class="qty">
                <button class="btn small" type="submit">Update</button>
            </form>
        </td>
        <td><?= money($line) ?></td>
        <td></td>
    </tr>
    <?php endforeach; ?>
    <tr class="total"><td colspan="3">Running total</td><td><?= money($total) ?></td><td></td></tr>
</table>
<p>
    <a class="btn" href="<?= url('checkout') ?>">Checkout</a>
    <a class="btn ghost" href="<?= url('cart_clear') ?>">Clear cart</a>
</p>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
