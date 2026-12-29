<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products;

use NordicMarket\Features\Products\Contracts\ProductRepository;
use NordicMarket\Features\Products\Dto\ProductDetail;
use NordicMarket\Features\Products\Dto\ProductPage;
use NordicMarket\Shared\Locale\Locale;

final readonly class ProductService
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function list(Locale $locale, int $page, int $perPage): ProductPage
    {
        return new ProductPage(
            products: $this->products->findAll($locale, $perPage, ($page - 1) * $perPage),
            page: $page,
            perPage: $perPage,
            total: $this->products->countAll(),
        );
    }

    public function findBySlug(string $slug, Locale $locale): ?ProductDetail
    {
        return $this->products->findBySlug($slug, $locale);
    }
}
