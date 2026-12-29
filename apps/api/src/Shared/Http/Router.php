<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Http;

use Closure;

final class Router
{
    /** @var list<array{method: string, pattern: string, handler: Closure(Request): JsonResponse}> */
    private array $routes = [];

    /** @param Closure(Request): JsonResponse $handler */
    public function add(string $method, string $path, Closure $handler): void
    {
        // /products/{slug} becomes the regex #^/products/(?<slug>[^/]+)$#
        $pattern = preg_replace_callback(
            '/[{]([a-zA-Z]+)[}]|[^{]+/',
            static fn (array $match): string => isset($match[1])
                ? "(?<{$match[1]}>[^/]+)"
                : preg_quote($match[0], '#'),
            $path,
        );

        $this->routes[] = ['method' => $method, 'pattern' => "#^$pattern$#D", 'handler' => $handler];
    }

    public function dispatch(Request $request): JsonResponse
    {
        // HEAD is the same as GET, but the server leaves out the body.
        $method = $request->method === 'HEAD' ? 'GET' : $request->method;
        $allowed = [];

        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $request->path, $match) !== 1) {
                continue;
            }

            if ($route['method'] !== $method) {
                $allowed[] = $route['method'];
                continue;
            }

            $params = array_filter($match, is_string(...), ARRAY_FILTER_USE_KEY);

            return $route['handler']($request->withParams(array_map(rawurldecode(...), $params)));
        }

        if ($allowed !== []) {
            throw new HttpException(405, 'method_not_allowed', 'Method not allowed', [
                'Allow' => implode(', ', array_unique($allowed)),
            ]);
        }

        throw HttpException::notFound('Route not found');
    }
}