<?php
// TV4 – Thanh toán: khai báo route giỏ hàng, thanh toán và VNPay

// Giỏ hàng
$router->get('/gio-hang', [CartController::class, 'index']);
$router->post('/gio-hang/them', [CartController::class, 'add']);
$router->post('/gio-hang/cap-nhat', [CartController::class, 'update']);
$router->post('/gio-hang/xoa', [CartController::class, 'remove']);
$router->post('/gio-hang/xoa-het', [CartController::class, 'clear']);

// Mã giảm giá & Thanh toán (mở lại khi TV4 thêm CheckoutController)
// $router->post('/thanh-toan/ap-ma', [CheckoutController::class, 'applyCoupon']);
// $router->get('/thanh-toan', [CheckoutController::class, 'index']);
// $router->post('/thanh-toan/dat-hang', [CheckoutController::class, 'placeOrder']);
// $router->get('/thanh-toan/thanh-cong/{code}', [CheckoutController::class, 'success']);

// VNPay Sandbox & Callback
$router->get('/thanh-toan/vnpay-test', [VNPayController::class, 'test']);
$router->post('/thanh-toan/vnpay-test', [VNPayController::class, 'createTest']);
$router->get('/thanh-toan/vnpay-return', [VNPayController::class, 'handleReturn']);
$router->get('/thanh-toan/vnpay-ipn', [VNPayController::class, 'handleIpn']);
