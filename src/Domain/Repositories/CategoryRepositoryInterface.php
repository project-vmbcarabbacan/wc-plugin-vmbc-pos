<?php

namespace VMBCPOS\Domain\Repositories;

interface CategoryRepositoryInterface
{
    public function getCategories(): array; // Category[]
}
