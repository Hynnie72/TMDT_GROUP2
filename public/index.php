<?php
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}
require __DIR__ . '/../app/core/bootstrap.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], current_path());
