<?php require __DIR__ . '/header.php'; ?>
<h2>Simulated payment</h2>
<p class="muted">This is a demonstration payment step &mdash; no card data is stored or charged.</p>
<form class="panel narrow" method="post" action="<?= url('thankyou', ['id' => (int)$order['id']]) ?>">
    <label>Card number <input type="text" value="4242 4242 4242 4242" readonly></label>
    <label>Name on card <input type="text" value="<?= h($order['customer_name']) ?>" readonly></label>
    <label>Amount <input type="text" value="<?= money($order['total']) ?>" readonly></label>
    <button class="btn" type="submit">Pay <?= money($order['total']) ?></button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
