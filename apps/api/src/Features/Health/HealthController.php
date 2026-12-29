<?php

declare(strict_types=1);

namespace NordicMarket\Features\Health;

final class HealthController
{
    /** @return array{status: string, php: string} */
    public function show(): array
    {
        return ['status' => 'ok', 'php' => PHP_VERSION];
    }
}