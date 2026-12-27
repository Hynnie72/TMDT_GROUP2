<?php
// Trang chủ TV1 ban đầu là trang tạm. Bootstrap nạp nentang trước sanpham,
// nên route '/' bên dưới sẽ thay thế trang tạm mà KHÔNG phải sửa file của TV1.
// Trước khi merge, xác nhận với TV1 nếu họ thay đổi quyền sở hữu route '/'.
$router->get('/', [CatalogController::class, 'home']);
$router->get('/danh-muc', [CatalogController::class, 'index']);
$router->get('/danh-muc/{slug}', [CatalogController::class, 'index']);
// Header tìm kiếm của TV1 đã dùng /tim-kiem.
$router->get('/tim-kiem', [CatalogController::class, 'index']);
