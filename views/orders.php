<?php require __DIR__ . '/header.php'; ?>
<h2>Orders</h2>
<?php if ($msg): ?><p class="ok"><?= h($msg) ?></p><?php endif; ?>
<table class="table">
    <tr><th>Order</th><th>Customer</th><th>Date / time</th><th>Total</th><th>Status</th><th></th></tr>
    <?php foreach ($orders as $o): ?>
    <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td><?= h($o['customer_name'] ?: 'Guest') ?></td>
        <td><?= h($o['created_at']) ?></td>
        <td><?= money($o['total']) ?></td>
        <td><?= h($o['status']) ?></td>
        <td><a href="<?= url('order_detail', ['id' => (int)$o['id']]) ?>">view details</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/footer.php'; ?>
