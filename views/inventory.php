<?php require __DIR__ . '/header.php'; ?>
<h2>Inventory</h2>
<?php if ($msg): ?><p class="ok"><?= h($msg) ?></p><?php endif; ?>
<table class="table">
    <tr><th>Dish</th><th>Category</th><th>Price</th><th>In stock</th><th>Set quantity</th></tr>
    <?php foreach ($dishes as $d): $q = (int)$d['quantity_remaining']; ?>
    <tr<?= $q === 0 ? ' class="row-sold"' : '' ?>>
        <td><?= h($d['name']) ?></td>
        <td><?= h($d['category']) ?></td>
        <td><?= money($d['price']) ?></td>
        <td><?= $q === 0 ? '<span class="badge sold">SOLD OUT</span>' : $q ?></td>
        <td>
            <form method="post" action="<?= url('inventory_update') ?>" class="inline">
                <input type="hidden" name="dish_id" value="<?= (int)$d['id'] ?>">
                <input type="number" name="qty" min="0" value="<?= $q ?>" class="qty">
                <button class="btn small" type="submit">Save</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/footer.php'; ?>
