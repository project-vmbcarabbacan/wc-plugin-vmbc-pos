<?php

namespace VMBCPOS\Domain\Entities;

class Category
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public ?string $image = null,
        public array $children = []
    ) {}
}
