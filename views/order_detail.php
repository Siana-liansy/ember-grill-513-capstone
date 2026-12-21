<?php require __DIR__ . '/header.php'; ?>
<h2>Order #<?= (int)$order['id'] ?></h2>
<?php if ($msg): ?><p class="ok"><?= h($msg) ?></p><?php endif; ?>
<p class="muted"><?= h($order['customer_name'] ?: 'Guest') ?> &middot; <?= h($order['customer_phone']) ?> &middot; <?= h($order['order_type']) ?><?= $order['address'] ? ' &middot; ' . h($order['address']) : '' ?> &middot; <?= h($order['created_at']) ?></p>
<table class="table">
    <tr><th>Dish</th><th>Qty</th><th>Unit price</th><th>Line total</th></tr>
    <?php foreach ($items as $it): ?>
    <tr><td><?= h($it['dish_name']) ?></td><td><?= (int)$it['qty'] ?></td><td><?= money($it['unit_price']) ?></td><td><?= money($it['line_total']) ?></td></tr>
    <?php endforeach; ?>
    <tr class="total"><td colspan="3">Grand total</td><td><?= money($order['total']) ?></td></tr>
</table>
<p>Lifecycle: new &rarr; preparing &rarr; ready &rarr; served &rarr; completed, with cancelled / refunded as terminal states. Current status: <strong><?= h($order['status']) ?></strong>.</p>
<?php if (in_array($order['status'], ['new','preparing'], true)): ?>
<form method="post" action="<?= url('order_cancel') ?>">
    <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
    <button class="btn danger" type="submit">Cancel order (restores stock)</button>
</form>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
