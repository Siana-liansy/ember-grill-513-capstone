<?php require __DIR__ . '/header.php'; ?>
<h2>Customer login</h2>
<?php if (!empty($_GET['need'])): ?><p class="alert">The SQLite menu is behind a customer login.</p><?php endif; ?>
<?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
<form class="panel narrow" method="post" action="<?= url('customer_login') ?>">
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Log in</button>
</form>
<p class="muted">Demo account for the marker: siana@example.com / Ember2026!</p>
<?php require __DIR__ . '/footer.php'; ?>
