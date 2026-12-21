<?php
class HomeController
{
    public static function index(): void
    {
        global $pdo;
        $dishes = (new DishModel($pdo))->all();
        $featured = array_slice($dishes, 0, 3);
        view('home', ['featured' => $featured, 'title' => 'Ember Grill - Sydney CBD']);
    }

    public static function about(): void
    {
        view('about', ['title' => 'About Ember Grill']);
    }
}
