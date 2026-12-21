<?php require __DIR__ . '/header.php'; ?>
<h2>Search the menu</h2>
<form class="panel" method="get" action="index.php">
    <input type="hidden" name="r" value="search">
    <label>Dish, description or category
        <input type="text" name="q" value="<?= h($q) ?>" placeholder="e.g. pizza, prawn, grill">
    </label>
    <button class="btn" type="submit">Search</button>
</form>

<?php if ($q !== ''): ?>
    <p class="muted"><?= count($items) ?> dish<?= count($items) === 1 ? '' : 'es' ?> matched &ldquo;<?= h($q) ?>&rdquo;.</p>
<?php endif; ?>

<?php if ($items): ?>
<div class="grid three">
<?php foreach ($items as $d):
    $stock = (int)$d['quantity_remaining'];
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
            <button class="btn" type="submit" <?= $soldOut ? 'disabled' : '' ?>>
                <?= $soldOut ? 'Sold out' : 'Add to cart' ?>
            </button>
        </form>
    </article>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
