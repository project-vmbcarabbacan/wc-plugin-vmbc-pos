<?php

namespace VMBCPOS\Presentation\Controllers;

use VMBCPOS\Application\DTOs\GetProductDto;
use VMBCPOS\Application\DTOs\SearchProductDto;
use VMBCPOS\Application\UseCases\ProductsUseCase;
use VMBCPOS\Application\UseCases\SearchProductUseCase;
use VMBCPOS\Infrastructure\Exceptions\ExceptionHandler;
use WP_REST_Request;

class ProductController
{
    public function products(WP_REST_Request $request)
    {
        global $vmbcPos;
        $useCase = $vmbcPos->make(ProductsUseCase::class);

        $slug = $request->get_param('slug');

        try {
            $dto = new GetProductDto(
                slug: $slug
            );

            $products = $useCase->execute($dto);

            wp_send_json_success($products);
        } catch (\Throwable $e) {
            ExceptionHandler::handle($e);
        }
    }

    public function productSearch(WP_REST_Request $request)
    {
        global $vmbcPos;
        $useCase = $vmbcPos->make(SearchProductUseCase::class);

        $search = $request->get_param('search');

        try {
            $dto = new SearchProductDto(
                search: $search
            );

            $products = $useCase->execute($dto);

            wp_send_json_success($products);
        } catch (\Throwable $e) {
            ExceptionHandler::handle($e);
        }
    }
}
