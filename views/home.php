<?php require __DIR__ . '/header.php'; ?>
<section class="hero">
    <h2>Order from Ember Grill, Pitt Street</h2>
    <p>Wood-fired grill, Sydney CBD. Browse the menu, build a cart, pay online and collect in 20 minutes.</p>
    <p class="hero-actions">
        <a class="btn" href="<?= url('menu') ?>">Browse the menu</a>
        <a class="btn ghost" href="<?= url('lookup') ?>">Track an order</a>
    </p>
</section>

<div class="grid three">
<?php foreach ($featured as $d): ?>
    <article class="card">
        <img src="<?= h($d['image']) ?>" alt="<?= h($d['name']) ?>">
        <h3><?= h($d['name']) ?></h3>
        <p class="muted"><?= h($d['category']) ?> &middot; <?= money($d['price']) ?></p>
        <p><?= h($d['description']) ?></p>
    </article>
<?php endforeach; ?>
</div>

<section class="panel">
    <h3>What this site does</h3>
    <ul>
        <li>Two menus from two data sources: a PHP array (public) and SQLite with PDO (customer login).</li>
        <li>Session cart, checkout, saved orders, simulated payment and Thank-You.</li>
        <li>Order lookup and one-click reorder at current prices.</li>
        <li>Staff area behind a session gate: inventory, kitchen queue, orders and revenue.</li>
    </ul>
</section>
<?php require __DIR__ . '/footer.php'; ?>
