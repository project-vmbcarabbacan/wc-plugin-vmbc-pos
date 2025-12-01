<?php

namespace VMBCPOS\Application\DTOs;

class SearchProductDto
{
    public string $search;

    public function __construct(string $search)
    {
        $this->search = sanitize_text_field($search);
    }
}
