<?php

declare(strict_types=1);

namespace NordicMarket\Features\Health;

use NordicMarket\Shared\Http\Router;

final class HealthRoutes
{
    public static function register(Router $router): void
    {
        $controller = new HealthController();

        $router->add('GET', '/api/v1/health', $controller->show(...));
    }
}