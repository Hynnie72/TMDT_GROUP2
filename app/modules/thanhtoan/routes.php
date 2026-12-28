<?php
// TV4: các route dưới đây tạm comment cho tới khi TV4 thêm CartController / CheckoutController / VNPayController ở Tuần 2 (31/12–06/01)
// (tránh lỗi HTTP 500 "Không tìm thấy handler" khi người dùng bấm vào trong Tuần 1).

// Giỏ hàng
// $router->get("/gio-hang", [CartController::class, "index"]);
// $router->post("/gio-hang/them", [CartController::class, "add"]);
// $router->post("/gio-hang/cap-nhat", [CartController::class, "update"]);
// $router->post("/gio-hang/xoa", [CartController::class, "remove"]);

// Mã giảm giá
// $router->post("/thanh-toan/ap-ma", [CheckoutController::class, "applyCoupon"]);

// Thanh toán & đặt hàng
// $router->get("/thanh-toan", [CheckoutController::class, "index"]);
// $router->post("/thanh-toan/dat-hang", [CheckoutController::class, "placeOrder"]);
// $router->get("/thanh-toan/thanh-cong/{code}", [CheckoutController::class, "success"]);

// VNPay callback
// $router->get("/thanh-toan/vnpay-return", [VNPayController::class, "handleReturn"]);
// $router->get("/thanh-toan/vnpay-ipn", [VNPayController::class, "handleIpn"]);
