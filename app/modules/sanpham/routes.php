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

// TV2 - Admin san pham va nhom hang 06/01
$router->get('/admin/san-pham', [ProductAdminController::class, 'products']);
$router->post('/admin/san-pham/luu', [ProductAdminController::class, 'saveProduct']);
$router->post('/admin/san-pham/{id}/an-hien', [ProductAdminController::class, 'toggleProduct']);
$router->post('/admin/san-pham/{id}/bien-the', [ProductAdminController::class, 'addVariant']);

$router->get('/admin/nhom-hang', [ProductAdminController::class, 'categories']);
$router->post('/admin/nhom-hang/luu', [ProductAdminController::class, 'saveCategory']);
$router->post('/admin/nhom-hang/{id}/an-hien', [ProductAdminController::class, 'toggleCategory']);