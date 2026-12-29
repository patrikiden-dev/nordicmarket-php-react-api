<?php

declare(strict_types=1);

use NordicMarket\Features\Health\HealthController;

require dirname(__DIR__) . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && $path === '/api/v1/health') {
    $controller = new HealthController();
    $body = ['data' => $controller->show()];
} else {
    http_response_code(404);
    $body = ['error' => ['code' => 'not_found', 'message' => 'Route not found']];
}

echo json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);