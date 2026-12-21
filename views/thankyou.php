<?php require __DIR__ . '/header.php'; ?>
<h2>Thank you</h2>
<p class="ok">Payment received for order #<?= (int)$order['id'] ?>. We will call <?= h($order['customer_phone']) ?> when it is ready.</p>
<table class="table">
    <tr><th>Order</th><td>#<?= (int)$order['id'] ?></td></tr>
    <tr><th>Status</th><td><?= h($order['status']) ?></td></tr>
    <tr><th>Type</th><td><?= h($order['order_type']) ?><?= $order['address'] ? ' &middot; ' . h($order['address']) : '' ?></td></tr>
    <tr><th>Total</th><td><?= money($order['total']) ?></td></tr>
</table>
<p><a class="btn" href="<?= url('lookup', ['order' => (int)$order['id']]) ?>">Track this order</a></p>
<?php require __DIR__ . '/footer.php'; ?>
