<?php require __DIR__ . '/header.php'; ?>
<h2><?= $source === 'array' ? 'Menu from a PHP array' : 'Menu from SQLite (PDO)' ?></h2>
<?php if ($m = take_flash('cart_error')): ?>
    <p class="alert"><?= h($m) ?></p>
<?php endif; ?>
<p class="muted">
    <?= $source === 'array'
        ? 'This page is rendered from MenuArrayModel::items() - no database call at all. Public viewing; log in to order.'
        : 'This page is rendered from the dishes table with a PDO prepared statement executed at request time.' ?>
</p>
<div class="grid three">
<?php foreach ($items as $d):
    $stock = (int)($d['quantity_remaining'] ?? $d['stock'] ?? 0);
    $soldOut = $stock === 0;
?>
    <article class="card<?= $soldOut ? ' soldout' : '' ?>">
        <img src="<?= h($d['image']) ?>" alt="<?= h($d['name']) ?>">
        <h3><?= h($d['name']) ?></h3>
        <p class="muted"><?= h($d['category']) ?> &middot; <?= money($d['price']) ?> &middot; <?= h(number_format((float)$d['rating'], 1)) ?> / 5</p>
        <p><?= h($d['description']) ?></p>
        <p>
            <?php if ($soldOut): ?>
                <span class="badge sold">SOLD OUT</span>
            <?php else: ?>
                <span class="badge"><?= $stock ?> in stock</span>
            <?php endif; ?>
        </p>
        <form method="post" action="<?= url('cart_add') ?>">
            <input type="hidden" name="dish_id" value="<?= (int)$d['id'] ?>">
            <input type="hidden" name="qty" value="1">
            <button class="btn" type="submit"
                <?= ($soldOut || $source === 'array') ? 'disabled' : '' ?>>
                <?= $soldOut ? 'Sold out' : 'Add to cart' ?>
            </button>
        </form>
    </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>
