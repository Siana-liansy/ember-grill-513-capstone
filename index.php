<?php
// index.php  -  the single public entry point. No page is loaded directly.
session_start();
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/helpers.php';

spl_autoload_register(function ($class) {
    foreach (['models', 'controllers'] as $dir) {
        $file = __DIR__ . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) { require_once $file; return; }
    }
});

$routes = [
    'home'             => ['HomeController','index'],
    'about'            => ['HomeController','about'],
    'menu'             => ['MenuController','arrayMenu'],
    'menusql'          => ['MenuController','sqlMenu'],
    'search'           => ['MenuController','search'],
    'customer_login'   => ['CustomerController','login'],
    'register'         => ['CustomerController','register'],
    'customer_logout'  => ['CustomerController','logout'],
    'cart'             => ['CartController','show'],
    'cart_add'         => ['CartController','add'],
    'cart_update'      => ['CartController','update'],
    'cart_clear'       => ['CartController','clear'],
    'checkout'         => ['CheckoutController','show'],
    'checkout_place'   => ['CheckoutController','store'],
    'confirm'          => ['CheckoutController','confirm'],
    'payment'          => ['CheckoutController','payment'],
    'thankyou'         => ['CheckoutController','thankyou'],
    'lookup'           => ['LookupController','show'],
    'reorder'          => ['LookupController','reorder'],
    'staff_login'      => ['StaffController','login'],
    'staff_logout'     => ['StaffController','logout'],
    'inventory'        => ['StaffController','inventory'],
    'inventory_update' => ['StaffController','inventoryUpdate'],
    'kitchen'          => ['StaffController','kitchen'],
    'order_status'     => ['StaffController','advance'],
    'orders'           => ['StaffController','orders'],
    'order_detail'     => ['StaffController','orderDetail'],
    'order_cancel'     => ['StaffController','cancel'],
    'dashboard'        => ['StaffController','dashboard'],
    'support'          => ['SupportController','form'],
    'api_menu'         => ['SupportController','apiMenu'],
];

$route = $_GET['r'] ?? 'home';
if (!isset($routes[$route])) {
    http_response_code(404);
    view('notfound', ['title' => 'Page not found']);
    exit;
}
[$class, $method] = $routes[$route];
$class::$method();
