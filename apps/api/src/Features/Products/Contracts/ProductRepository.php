<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products\Contracts;

use NordicMarket\Features\Products\Dto\ProductDetail;
use NordicMarket\Features\Products\Dto\ProductSummary;
use NordicMarket\Shared\Locale\Locale;

interface ProductRepository
{
    /** @return list<ProductSummary> */
    public function findAll(Locale $locale, int $limit, int $offset): array;

    public function countAll(): int;

    public function findBySlug(string $slug, Locale $locale): ?ProductDetail;
}
