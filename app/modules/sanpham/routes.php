<?php
// TV2: trang chủ ('/'), danh mục và tìm kiếm sản phẩm
$router->get('/', [CatalogController::class, 'home']);
$router->get('/danh-muc', [CatalogController::class, 'index']);
$router->get('/danh-muc/{slug}', [CatalogController::class, 'index']);
$router->get('/tim-kiem', [CatalogController::class, 'index']);
