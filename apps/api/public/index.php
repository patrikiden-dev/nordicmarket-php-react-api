<?php

declare(strict_types=1);

use NordicMarket\Features\Health\HealthController;
use NordicMarket\Shared\Config\AppConfig;
use NordicMarket\Shared\Config\ConfigException;
use NordicMarket\Shared\Config\EnvFile;

// Safe default: errors go to the log, never to the visitor.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require dirname(__DIR__) . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

try {
    $config = AppConfig::fromArray(EnvFile::read(dirname(__DIR__) . '/.env'));
} catch (ConfigException $exception) {
    error_log('Config error: ' . $exception->getMessage());
    http_response_code(500);
    echo '{"error":{"code":"server_error","message":"Something went wrong"}}';
    exit;
}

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