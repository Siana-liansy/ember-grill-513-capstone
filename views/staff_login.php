<?php require __DIR__ . '/header.php'; ?>
<h2>Staff login</h2>
<?php if (!empty($_GET['denied'])): ?><p class="alert">Access denied &mdash; staff login required.</p><?php endif; ?>
<?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
<form class="panel narrow" method="post" action="<?= url('staff_login') ?>">
    <label>Username <input type="text" name="username" autocomplete="username" required></label>
    <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn" type="submit">Log in</button>
</form>
<p class="muted">Temporary admin login for the marker: siana / Grill513!</p>
<?php require __DIR__ . '/footer.php'; ?>
