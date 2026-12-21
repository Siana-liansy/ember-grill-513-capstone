<?php
// api/menu.php  -  the live JSON endpoint for the PHP array menu.
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../models/MenuArrayModel.php';
echo json_encode(MenuArrayModel::items(), JSON_PRETTY_PRINT);
