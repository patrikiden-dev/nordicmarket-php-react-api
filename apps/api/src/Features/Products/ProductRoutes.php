<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products;

use Closure;
use NordicMarket\Shared\Http\Request;
use NordicMarket\Shared\Http\Router;
use PDO;

final class ProductRoutes
{
    /** @param Closure(): PDO $database */
    public static function register(Router $router, Closure $database): void
    {
        // Built only when a product route is used, so other routes need no database.
        $controller = static fn (): ProductController => new ProductController(
            new ProductService(new PdoProductRepository($database())),
        );

        $router->add('GET', '/api/v1/products', static fn (Request $request) => $controller()->index($request));
        $router->add('GET', '/api/v1/products/{slug}', static fn (Request $request) => $controller()->show($request));
    }
}
