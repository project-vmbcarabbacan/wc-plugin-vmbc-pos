<?php

namespace VMBCPOS\Application\DTOs;

class GetProductDto
{
    public string $slug;

    public function __construct(string $slug)
    {
        $this->slug = $slug;
    }
}
