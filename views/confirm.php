<?php require __DIR__ . '/header.php'; ?>
<h2>Order #<?= (int)$order['id'] ?> confirmed</h2>
<p class="ok">Thank you <?= h($order['customer_name']) ?>. Your <?= h($order['order_type']) ?> order is saved with status <strong><?= h($order['status']) ?></strong>.</p>
<table class="table">
    <tr><th>Dish</th><th>Qty</th><th>Unit</th><th>Line</th></tr>
    <?php foreach ($items as $it): ?>
    <tr><td><?= h($it['dish_name']) ?></td><td><?= (int)$it['qty'] ?></td><td><?= money($it['unit_price']) ?></td><td><?= money($it['line_total']) ?></td></tr>
    <?php endforeach; ?>
    <tr class="total"><td colspan="3">Total</td><td><?= money($order['total']) ?></td></tr>
</table>
<p><a class="btn" href="<?= url('payment', ['id' => (int)$order['id']]) ?>">Continue to payment</a></p>
<?php require __DIR__ . '/footer.php'; ?>
