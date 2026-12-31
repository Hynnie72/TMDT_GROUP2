<?php
// TV1: khai báo route nền tảng (trang chủ '/' do module sanpham của TV2 phụ trách)
$router->get('/admin', [HomeController::class, 'adminHome']);
$router->get('/mau-giao-dien', [HomeController::class, 'uiKit']);
$router->get('/mau-giao-dien/admin', [HomeController::class, 'uiKitAdmin']);
