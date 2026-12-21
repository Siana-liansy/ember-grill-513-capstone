<?php
// includes/helpers.php  -  small shared functions, no HTML, no SQL.
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function url($route, array $params = []) {
    $q = array_merge(['r' => $route], $params);
    return 'index.php?' . http_build_query($q);
}

function view($name, array $data = []) {
    extract($data, EXTR_SKIP);
    require __DIR__ . '/../views/' . $name . '.php';
}

function redirect($route, array $params = []) {
    header('Location: ' . url($route, $params));
    exit;
}

function require_staff() {
    if (empty($_SESSION['staff'])) {
        redirect('staff_login', ['denied' => 1]);
    }
}

function require_customer() {
    if (empty($_SESSION['customer'])) {
        redirect('customer_login', ['need' => 1]);
    }
}

function flash($key, $msg = null) {
    if ($msg === null) { return $_SESSION['flash'][$key] ?? null; }
    $_SESSION['flash'][$key] = $msg;
}

function take_flash($key) {
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

function money($n) { return '$' . number_format((float)$n, 2); }

function minutes_ago($createdAt) {
    return (int) floor((time() - strtotime($createdAt)) / 60);
}
