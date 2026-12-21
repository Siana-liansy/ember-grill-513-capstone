<?php require __DIR__ . '/header.php'; ?>
<h2>Checkout</h2>
<?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
<form class="panel" method="post" action="<?= url('checkout_place') ?>">
    <label>Name <input type="text" name="name" required value="<?= h($_SESSION['customer']['name'] ?? '') ?>"></label>
    <label>Phone <input type="text" name="phone" required placeholder="04xx xxx xxx"></label>
    <label>Order type
        <select name="order_type" onchange="document.getElementById('addr').style.display = this.value === 'delivery' ? 'block' : 'none'">
            <option value="pickup">Pick-up</option>
            <option value="delivery">Delivery</option>
        </select>
    </label>
    <label id="addr" style="display:none">Delivery address <input type="text" name="address"></label>
    <table class="table">
        <?php $total = 0; foreach ($cart as $l): $line = $l['price'] * $l['qty']; $total += $line; ?>
        <tr><td><?= h($l['name']) ?> &times; <?= (int)$l['qty'] ?></td><td><?= money($line) ?></td></tr>
        <?php endforeach; ?>
        <tr class="total"><td>Total</td><td><?= money($total) ?></td></tr>
    </table>
    <button class="btn" type="submit">Place order</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
