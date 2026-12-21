<?php require __DIR__ . '/header.php'; ?>
<h2>Order lookup and reorder</h2>
<form class="panel" method="get" action="index.php">
    <input type="hidden" name="r" value="lookup">
    <label>Order number <input type="number" name="order" min="1" value="<?= $number ?: '' ?>"></label>
    <label>or your phone <input type="text" name="phone" value="<?= h($phone) ?>" placeholder="04xx xxx xxx"></label>
    <button class="btn" type="submit">Find my orders</button>
</form>
<?php foreach ($orders as $o): ?>
    <section class="panel">
        <h3>Order #<?= (int)$o['id'] ?> &middot; <?= h($o['status']) ?> &middot; <?= money($o['total']) ?></h3>
        <p class="muted"><?= h($o['customer_name']) ?> &middot; <?= h($o['order_type']) ?> &middot; <?= h($o['created_at']) ?></p>
        <table class="table">
            <tr><th>Dish</th><th>Qty</th><th>Unit</th><th>Line</th></tr>
            <?php foreach ($o['items'] as $it): ?>
            <tr><td><?= h($it['dish_name']) ?></td><td><?= (int)$it['qty'] ?></td><td><?= money($it['unit_price']) ?></td><td><?= money($it['line_total']) ?></td></tr>
            <?php endforeach; ?>
        </table>
        <form method="post" action="<?= url('reorder') ?>">
            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
            <button class="btn" type="submit">Reorder these items</button>
        </form>
    </section>
<?php endforeach; ?>
<?php require __DIR__ . '/footer.php'; ?>
