<?php
$router->get('/quan-ly/don-hang', [DonHangController::class, 'manage']);
$router->post('/quan-ly/don-hang', [DonHangController::class, 'status']);
$router->get('/quan-ly/don-hang/tao', [DonHangController::class, 'createForm']);
$router->post('/quan-ly/don-hang/tao', [DonHangController::class, 'store']);
$router->get('/quan-ly/kho', [DonHangController::class, 'stock']);
$router->post('/quan-ly/kho', [DonHangController::class, 'receive']);
$router->get('/don-cua-toi', [DonHangController::class, 'history']);
$router->post('/don-cua-toi/mua-lai', [DonHangController::class, 'reorder']);
$router->get('/tra-cuu-don', [DonHangController::class, 'lookup']);
$router->post('/tra-cuu-don', [DonHangController::class, 'lookup']);
