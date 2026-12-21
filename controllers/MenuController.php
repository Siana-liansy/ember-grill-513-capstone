<?php
class MenuController
{
    public static function arrayMenu(): void
    {
        $items = MenuArrayModel::items();
        view('menu', ['items' => $items, 'source' => 'array', 'title' => 'Menu (PHP array)']);
    }

    public static function sqlMenu(): void
    {
        require_customer();
        global $pdo;
        $items = (new DishModel($pdo))->all();
        view('menu', ['items' => $items, 'source' => 'sqlite', 'title' => 'Menu (SQLite)']);
    }

    public static function search(): void
    {
        global $pdo;
        $q = trim($_GET['q'] ?? '');
        $items = $q === '' ? [] : (new DishModel($pdo))->search($q);
        view('search', ['items' => $items, 'q' => $q, 'title' => 'Search the menu']);
    }
}
