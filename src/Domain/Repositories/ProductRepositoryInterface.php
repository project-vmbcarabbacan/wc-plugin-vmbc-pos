<?php

namespace VMBCPOS\Domain\Repositories;

use VMBCPOS\Domain\ValueObjects\ID;

interface ProductRepositoryInterface
{
    public function getProductsByCategorySlug(string $slug);
    public function getProductById(ID $product_id);
    public function searchProducts(string $search);
}
