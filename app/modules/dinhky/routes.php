<?php
$router->get('/goi-dinh-ky', [SubscriptionController::class, 'index']);
$router->post('/goi-dinh-ky', [SubscriptionController::class, 'store']);
$router->post('/goi-dinh-ky/{id}/settings', [SubscriptionController::class, 'update']);
$router->post('/goi-dinh-ky/{id}/skip', [SubscriptionController::class, 'skipNextCycle']);

$router->get('/diem-thuong', [PointsController::class, 'index']);
$router->get('/admin/diem-thuong', [PointsController::class, 'admin']);
$router->post('/admin/diem-thuong', [PointsController::class, 'adjust']);

$router->get('/gioi-thieu', [ReferralController::class, 'index']);
$router->post('/gioi-thieu', [ReferralController::class, 'redeem']);

$router->get('/lien-he', [ContactController::class, 'index']);
$router->post('/lien-he', [ContactController::class, 'store']);
$router->get('/admin/lien-he', [ContactController::class, 'adminIndex']);
$router->post('/admin/lien-he/{id}', [ContactController::class, 'update']);
