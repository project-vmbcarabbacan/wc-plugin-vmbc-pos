<?php

namespace VMBCPOS\Application\UseCases;

use VMBCPOS\Application\DTOs\SearchProductDto;
use VMBCPOS\Domain\ValueObjects\ID;
use VMBCPOS\Domain\Entities\Product;
use VMBCPOS\Infrastructure\Config\ExternalService;

class SearchProductUseCase
{

    public function __construct(public $pos) {}

    public function execute(SearchProductDto $dto)
    {
        $products = [];
        foreach ($this->pos->searchProduct($dto) as $id) {
            $product = $this->pos->getProductById(new ID(($id)));

            if (!$product) continue;

            $main_image_id = $product->get_image_id();

            $products[] = new Product(
                id: $product->get_id(),
                name: $product->get_name(),
                price: (float)$product->get_price(),
                regular_price: (float)$product->get_regular_price(),
                sale_price: (float) $product->get_sale_price() ?? (float) '0.00',
                type: $product->get_type(),
                stock_status: $product->get_stock_status(),
                image: !empty(wp_get_attachment_url($main_image_id)) ? wp_get_attachment_url($main_image_id) : ExternalService::DEFAULT_IMAGE,
                sku: $product->get_sku(),
                currency: get_woocommerce_currency_symbol(get_woocommerce_currency()),
                stock: $product->get_stock_quantity(),
                variables: $this->pos->productVariableByProductId(new ID($product->get_id()))
            );
        }

        return $products;
    }
}
