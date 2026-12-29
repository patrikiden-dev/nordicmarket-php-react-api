<?php

declare(strict_types=1);

use NordicMarket\Features\Health\HealthRoutes;
use NordicMarket\Features\Products\ProductRoutes;
use NordicMarket\Shared\Config\AppConfig;
use NordicMarket\Shared\Config\EnvFile;
use NordicMarket\Shared\Database\ConnectionFactory;
use NordicMarket\Shared\Http\HttpException;
use NordicMarket\Shared\Http\JsonResponse;
use NordicMarket\Shared\Http\Request;
use NordicMarket\Shared\Http\Router;

// Safe default: errors go to the log, never to the visitor.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require dirname(__DIR__) . '/vendor/autoload.php';

try {
    $config = AppConfig::fromArray(EnvFile::read(dirname(__DIR__) . '/.env'));

    $database = static fn (): PDO => new ConnectionFactory($config->database)->create();

    $router = new Router();
    HealthRoutes::register($router);
    ProductRoutes::register($router, $database);

    $response = $router->dispatch(Request::fromGlobals());
} catch (HttpException $exception) {
    $response = JsonResponse::error(
        $exception->status,
        $exception->errorCode,
        $exception->getMessage(),
        $exception->headers,
    );
} catch (Throwable $exception) {
    error_log((string) $exception);
    $response = JsonResponse::error(500, 'server_error', 'Something went wrong');
}

$response->send();
