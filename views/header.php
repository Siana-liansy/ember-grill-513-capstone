<?php
$title  = $title ?? 'Ember Grill';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> &middot; Ember Grill</title>
<link rel="stylesheet" href="assets/style.css?v=12">
<?= $extraHead ?? '' ?>
</head>
<body>
<header class="site-header">
    <div class="brand">
        <span class="flame">&#9670;</span>
        <div>
            <h1>Ember Grill</h1>
            <p>Restaurant operations &middot; Sydney CBD</p>
        </div>
    </div>
    <nav class="site-nav">
        <a class="<?= $active === 'home' ? 'on' : '' ?>" href="<?= url('home') ?>">Home</a>
        <a class="<?= $active === 'about' ? 'on' : '' ?>" href="<?= url('about') ?>">About</a>
        <a class="<?= $active === 'menu' ? 'on' : '' ?>" href="<?= url('menu') ?>">Menu</a>
        <a class="<?= $active === 'menusql' ? 'on' : '' ?>" href="<?= url('menusql') ?>">Menu DB</a>
        <a class="<?= $active === 'search' ? 'on' : '' ?>" href="<?= url('search') ?>">Search</a>
        <a class="<?= $active === 'cart' ? 'on' : '' ?>" href="<?= url('cart') ?>">Cart</a>
        <a class="<?= $active === 'lookup' ? 'on' : '' ?>" href="<?= url('lookup') ?>">Track order</a>
        <a class="<?= $active === 'support' ? 'on' : '' ?>" href="<?= url('support') ?>">Support</a>
        <?php if (!empty($_SESSION['customer'])): ?>
            <a class="staff" href="<?= url('customer_logout') ?>"><?= h($_SESSION['customer']['name']) ?> &middot; log out</a>
        <?php else: ?>
            <a class="staff" href="<?= url('customer_login') ?>">Login</a>
        <?php endif; ?>
        <?php if (!empty($_SESSION['staff'])): ?>
            <span class="divider"></span>
            <a class="<?= $active === 'inventory' ? 'on' : '' ?>" href="<?= url('inventory') ?>">Inventory</a>
            <a class="<?= $active === 'kitchen' ? 'on' : '' ?>" href="<?= url('kitchen') ?>">Kitchen</a>
            <a class="<?= $active === 'orders' ? 'on' : '' ?>" href="<?= url('orders') ?>">Orders</a>
            <a class="<?= $active === 'dashboard' ? 'on' : '' ?>" href="<?= url('dashboard') ?>">Revenue</a>
            <a class="logout" href="<?= url('staff_logout') ?>">Staff out</a>
        <?php else: ?>
            <a class="staff" href="<?= url('staff_login') ?>">Staff</a>
        <?php endif; ?>
    </nav>
</header>
<main class="wrap">



