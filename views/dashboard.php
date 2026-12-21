<?php require __DIR__ . '/header.php'; ?>
<h2>Revenue dashboard</h2>
<section class="grid two">
    <div class="panel"><h3>Grand total (served orders)</h3><p class="big"><?= money($total) ?></p></div>
    <div class="panel">
        <h3>Revenue, last 7 days</h3>
        <table class="table">
            <tr><th>Date</th><th>Revenue</th></tr>
            <?php foreach ($days as $d): ?>
            <tr><td><?= h($d['day']) ?></td><td><?= money($d['revenue']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<section class="grid two">
    <div class="panel">
        <h3>Top 5 best-selling dishes</h3>
        <table class="table">
            <tr><th>Dish</th><th>Qty sold</th></tr>
            <?php foreach ($top as $t): ?>
            <tr><td><?= h($t['dish_name']) ?></td><td><?= (int)$t['qty'] ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="panel">
        <h3>Most recent 10 orders</h3>
        <table class="table">
            <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr>
            <?php foreach ($recent as $r): ?>
            <tr><td>#<?= (int)$r['id'] ?></td><td><?= h($r['customer_name'] ?: 'Guest') ?></td><td><?= money($r['total']) ?></td><td><?= h($r['status']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
