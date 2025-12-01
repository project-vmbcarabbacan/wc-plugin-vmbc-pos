<?php

namespace VMBCPOS\Domain\Entities;

class Product
{
    public int $id;
    public string $name;
    public float $price;
    public string $type;
    public float $regular_price;
    public string $stock_status;
    public string $image;
    public string $currency;
    public ?float $sale_price;
    public ?string $sku;
    public ?int $stock;
    public ?array $variables;

    public function __construct(
        int $id,
        string $name,
        float $price,
        string $type,
        float $regular_price,
        string $stock_status,
        string $image,
        string $currency,
        ?float $sale_price = null,
        ?string $sku = null,
        ?int $stock = null,
        ?array $variables = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->type = $type;
        $this->regular_price = $regular_price;
        $this->stock_status = $stock_status;
        $this->image = $image;
        $this->currency = $currency;
        $this->sale_price   = ($sale_price !== null && $sale_price !== '')
            ? floatval($sale_price)
            : null;
        $this->sku = $sku;
        $this->stock = $stock;
        $this->variables = $variables;
    }
}
