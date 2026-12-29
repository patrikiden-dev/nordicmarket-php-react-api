<?php

declare(strict_types=1);

namespace NordicMarket\Features\Health;

use NordicMarket\Shared\Http\JsonResponse;
use NordicMarket\Shared\Http\Request;

final class HealthController
{
    public function show(Request $request): JsonResponse
    {
        return JsonResponse::data(['status' => 'ok', 'php' => PHP_VERSION]);
    }
}