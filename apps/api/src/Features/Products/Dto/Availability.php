<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products\Dto;

enum Availability: string
{
    private const int LOW_STOCK_LIMIT = 5;

    case InStock = 'in_stock';
    case LowStock = 'low_stock';
    case OutOfStock = 'out_of_stock';

    public static function fromStock(int $stock): self
    {
        return match (true) {
            $stock <= 0 => self::OutOfStock,
            $stock <= self::LOW_STOCK_LIMIT => self::LowStock,
            default => self::InStock,
        };
    }
}
