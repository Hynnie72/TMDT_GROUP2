<?php
// TV2: trang chủ ('/'), danh mục và tìm kiếm sản phẩm
$router->get('/', [CatalogController::class, 'home']);
$router->get('/danh-muc', [CatalogController::class, 'index']);
$router->get('/danh-muc/{slug}', [CatalogController::class, 'index']);
$router->get('/tim-kiem', [CatalogController::class, 'index']);

// TV2: chi tiet san pham - 02/01
$router->get('/san-pham/{slug}', [CatalogController::class, 'detail']);

// TV2: goi y tim kiem 04/01
$router->get('/goi-y-tim-kiem', [CatalogController::class, 'suggest']);
