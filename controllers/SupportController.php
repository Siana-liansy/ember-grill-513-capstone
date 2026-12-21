<?php
class SupportController
{
    public static function form(): void
    {
        header('Location: send_email/index.php');
        exit;
    }

    public static function apiMenu(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(MenuArrayModel::items(), JSON_PRETTY_PRINT);
    }
}
