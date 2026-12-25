<?php
// TV1: khai báo route nền tảng
$router->get('/', [HomeController::class, 'index']);
$router->get('/mau-giao-dien', [HomeController::class, 'uiKit']);
$router->get('/mau-giao-dien/admin', [HomeController::class, 'uiKitAdmin']);
