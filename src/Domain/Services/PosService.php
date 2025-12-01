<?php

namespace VMBCPOS\Domain\Services;

use VMBCPOS\Application\DTOs\SearchProductDto;
use VMBCPOS\Domain\Entities\Order;
use VMBCPOS\Domain\ValueObjects\ID;
use VMBCPOS\Infrastructure\Config\ExternalService;

class PosService
{

    public function __construct(
        public $category,
        public $product,
        public $order
    ) {}

    public function categories()
    {
        return $this->category->getCategories();
    }

    public function products(string $slug)
    {
        return $this->product->getProductsByCategorySlug($slug);
    }

    public function productVariableByProductId(ID $product_id)
    {
        $product = $this->getProductById($product_id);

        if (! $product || $product->get_type() !== 'variable') {
            return [];
        }

        $variations = [];

        foreach ($product->get_children() as $variation_id) {
            $variation = $this->getProductById(new ID($variation_id));

            if (!$variation->is_in_stock()) continue;

            $main_image_id = $variation->get_image_id();

            $variations[] = [
                'id'           => $variation_id,
                'parent_id'     => $product_id->value(),
                'name'           => $variation->get_name(),
                'sku'          => $variation->get_sku(),
                'price'        => (float) $variation->get_price(),
                'regular_price' => (float) $variation->get_regular_price(),
                'sale_price'   => (float) $variation->get_sale_price() ?? (float) '0.00',
                'attributes'   => $variation->get_attributes(),
                'image'        => !empty(wp_get_attachment_url($main_image_id)) ? wp_get_attachment_url($main_image_id) : ExternalService::DEFAULT_IMAGE,
                'currency'      => get_woocommerce_currency_symbol(get_woocommerce_currency()),
                'type'          => 'simple',
                'stock_status' => $variation->get_stock_status(),
                'stock'    => $variation->get_stock_quantity(),
            ];
        }

        return $variations;
    }

    public function searchProduct(SearchProductDto $dto)
    {
        return $this->product->searchProducts($dto->search);
    }

    public function getProductById(ID $product_id)
    {
        return $this->product->getProductById($product_id);
    }

    public function order(Order $order)
    {
        return $this->order->save($order);
    }
}
