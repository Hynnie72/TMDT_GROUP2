<?php
// TV4: khai bao route, vd $router->get("/duong-dan", [TenController::class, "index"]);
// Giỏ hàng
$router->get("/gio-hang", [CartController::class, "index"]);
$router->post("/gio-hang/them", [CartController::class, "add"]);
$router->post("/gio-hang/cap-nhat", [CartController::class, "update"]);
$router->post("/gio-hang/xoa", [CartController::class, "remove"]);

// Mã giảm giá
$router->post("/thanh-toan/ap-ma", [CheckoutController::class, "applyCoupon"]);

// Thanh toán & đặt hàng
$router->get("/thanh-toan", [CheckoutController::class, "index"]);
$router->post("/thanh-toan/dat-hang", [CheckoutController::class, "placeOrder"]);
$router->get("/thanh-toan/thanh-cong/{code}", [CheckoutController::class, "success"]);

// VNPay callback
$router->get("/thanh-toan/vnpay-return", [VNPayController::class, "handleReturn"]);
$router->get("/thanh-toan/vnpay-ipn", [VNPayController::class, "handleIpn"]);
