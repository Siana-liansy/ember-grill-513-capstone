<?php require __DIR__ . '/header.php'; ?>
<h2>Create an account</h2>
<?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
<form class="panel" method="post" action="<?= url('register') ?>">
    <label>Name <input type="text" name="name" required value="<?= h($old['name'] ?? '') ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= h($old['email'] ?? '') ?>"></label>
    <label>Phone <input type="tel" name="phone" required placeholder="04xx xxx xxx" value="<?= h($old['phone'] ?? '') ?>"></label>
    <label>Password (min 8 characters) <input type="password" name="password" required minlength="8"></label>
    <label>Confirm password <input type="password" name="password2" required minlength="8"></label>
    <button class="btn" type="submit">Create account and open the menu</button>
</form>
<p class="muted">Already registered? <a href="<?= url('customer_login') ?>">Log in</a></p>
<?php require __DIR__ . '/footer.php'; ?>
