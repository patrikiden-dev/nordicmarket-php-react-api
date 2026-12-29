<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products;

use NordicMarket\Shared\Http\HttpException;
use NordicMarket\Shared\Http\JsonResponse;
use NordicMarket\Shared\Http\Request;
use NordicMarket\Shared\Locale\Locale;

final readonly class ProductController
{
    public function __construct(private ProductService $service)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $result = $this->service->list(
            locale: Locale::fromRequest($request),
            page: $request->queryInt('page', default: 1, min: 1, max: 10_000),
            perPage: $request->queryInt('perPage', default: 20, min: 1, max: 100),
        );

        return JsonResponse::data($result->products, meta: $result->meta());
    }

    public function show(Request $request): JsonResponse
    {
        $product = $this->service->findBySlug($request->param('slug'), Locale::fromRequest($request))
            ?? throw HttpException::notFound('Product not found');

        return JsonResponse::data($product->toArray());
    }
}
