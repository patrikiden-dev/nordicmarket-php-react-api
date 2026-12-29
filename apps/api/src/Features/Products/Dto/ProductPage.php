<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products\Dto;

final readonly class ProductPage
{
    /** @param list<ProductSummary> $products */
    public function __construct(
        public array $products,
        public int $page,
        public int $perPage,
        public int $total,
    ) {
    }

    /** @return array{page: int, perPage: int, total: int, totalPages: int} */
    public function meta(): array
    {
        return [
            'page' => $this->page,
            'perPage' => $this->perPage,
            'total' => $this->total,
            'totalPages' => (int) ceil($this->total / $this->perPage),
        ];
    }
}
