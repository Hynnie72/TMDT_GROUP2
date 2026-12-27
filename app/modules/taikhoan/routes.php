<?php
// TV3 - Tai khoan
$router->get('/dang-nhap', [TaiKhoanController::class, 'dangNhap']);
$router->post('/dang-nhap', [TaiKhoanController::class, 'dangNhap']);
$router->get('/dang-ky', [TaiKhoanController::class, 'dangKy']);
$router->post('/dang-ky', [TaiKhoanController::class, 'dangKy']);
$router->get('/dang-xuat', [TaiKhoanController::class, 'dangXuat']);
$router->get('/quen-mat-khau', [TaiKhoanController::class, 'quenMatKhau']);
$router->post('/quen-mat-khau', [TaiKhoanController::class, 'quenMatKhau']);
$router->get('/dat-lai-mat-khau', [TaiKhoanController::class, 'datLaiMatKhau']);
$router->post('/dat-lai-mat-khau', [TaiKhoanController::class, 'datLaiMatKhau']);
$router->get('/xac-minh-email', [TaiKhoanController::class, 'xacMinhEmail']);
$router->get('/dang-nhap/google', [GoogleController::class, 'start']);
$router->get('/dang-nhap/google-callback', [GoogleController::class, 'callback']);
$router->get('/tai-khoan', [HoSoController::class, 'index']);
$router->post('/tai-khoan', [HoSoController::class, 'update']);
$router->post('/tai-khoan/mat-khau', [HoSoController::class, 'password']);
$router->post('/tai-khoan/dia-chi', [HoSoController::class, 'saveAddress']);
$router->post('/tai-khoan/dia-chi/{id}/xoa', [HoSoController::class, 'deleteAddress']);
$router->post('/tai-khoan/thu-cung', [HoSoController::class, 'savePet']);
$router->post('/tai-khoan/thu-cung/{id}/xoa', [HoSoController::class, 'deletePet']);
$router->get('/admin/nguoi-dung', [QuanTriNguoiDungController::class, 'users']);
$router->post('/admin/nguoi-dung/{id}', [QuanTriNguoiDungController::class, 'save']);
$router->get('/admin/nhat-ky', [QuanTriNguoiDungController::class, 'logs']);
