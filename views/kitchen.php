<?php require __DIR__ . '/header.php'; ?>
<h2>Kitchen queue</h2>
<?php if ($msg): ?><p class="alert"><?= h($msg) ?></p><?php endif; ?>
<p class="muted">Only orders that are not cancelled and not served, oldest first. LATE = still new after 10 minutes.</p>
<table class="table">
    <tr><th>Order</th><th>Customer</th><th>Dishes</th><th>Total</th><th>Minutes ago</th><th>Status</th><th>Next step</th></tr>
    <?php foreach ($orders as $o):
        $mins = minutes_ago($o['created_at']);
        $late = ($o['status'] === 'new' && $mins >= 10);
    ?>
    <tr<?= $late ? ' class="row-late"' : '' ?>>
        <td>#<?= (int)$o['id'] ?> <?= $late ? '<span class="badge late">LATE ' . $mins . ' min</span>' : '' ?></td>
        <td><?= h($o['customer_name'] ?: 'Guest') ?></td>
        <td><?php foreach ($o['dishes'] as $i => $dd): ?><?= $i ? ', ' : '' ?><?= h($dd['dish_name']) ?> &times;<?= (int)$dd['qty'] ?><?php endforeach; ?></td>
        <td><?= money($o['total']) ?></td>
        <td><?= $mins ?> min</td>
        <td><?= h($o['status']) ?></td>
        <td>
            <?php $nxt = ['new' => 'preparing', 'preparing' => 'ready', 'ready' => 'served'][$o['status']] ?? null; ?>
            <?php if ($nxt): ?>
            <form method="post" action="<?= url('order_status') ?>" class="inline">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <input type="hidden" name="to" value="<?= h($nxt) ?>">
                <button class="btn small" type="submit">Mark as <?= ucfirst($nxt) ?></button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/footer.php'; ?>
