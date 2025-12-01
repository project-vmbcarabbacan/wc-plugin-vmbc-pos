<?php

namespace VMBCPOS\Application\UseCases;

use VMBCPOS\Domain\Entities\Product;
use VMBCPOS\Application\DTOs\GetProductDto;
use VMBCPOS\Application\Exceptions\ProductUseCaseException;
use VMBCPOS\Domain\ValueObjects\ID;
use VMBCPOS\Infrastructure\Config\ExternalService;

class ProductsUseCase
{

    public function __construct(public $pos) {}

    public function execute(GetProductDto $dto)
    {
        $products = $this->pos->products($dto->slug);


        if (count($products) === 0) throw new ProductUseCaseException('Product is not available');

        $out = [];

        foreach ($products as $p) {
            if (!$p->is_in_stock())  continue;

            $main_image_id = $p->get_image_id();

            $out[] = new Product(
                id: $p->get_id(),
                name: $p->get_name(),
                price: (float)$p->get_price(),
                regular_price: (float)$p->get_regular_price(),
                sale_price: (float) $p->get_sale_price() ?? (float) '0.00',
                type: $p->get_type(),
                stock_status: $p->get_stock_status(),
                image: !empty(wp_get_attachment_url($main_image_id)) ? wp_get_attachment_url($main_image_id) : ExternalService::DEFAULT_IMAGE,
                sku: $p->get_sku(),
                currency: get_woocommerce_currency_symbol(get_woocommerce_currency()),
                stock: $p->get_stock_quantity(),
                variables: $this->pos->productVariableByProductId(new ID($p->get_id()))
            );
        }

        return $out;
    }
}
