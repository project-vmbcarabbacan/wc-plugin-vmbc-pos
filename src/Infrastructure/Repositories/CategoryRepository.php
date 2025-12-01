<?php

namespace VMBCPOS\Infrastructure\Repositories;

use VMBCPOS\Domain\Entities\Category;
use VMBCPOS\Domain\Repositories\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{

    public function getCategories(): array
    {
        return $this->buildCategoryTree(0);
    }

    public function buildCategoryTree(int $parent_id): array
    {
        $categories = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'parent'     => $parent_id
        ]);

        $out = [];
        foreach ($categories as $cat) {

            if (empty($cat->name)) continue;

            $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
            $image = wp_get_attachment_url($thumbnail_id);

            // Build the Category object
            $category = new Category(
                id: $cat->term_id,
                name: $cat->name,
                slug: $cat->slug,
                image: $image,
                // Add recursive children
                children: $this->buildCategoryTree($cat->term_id)
            );

            $out[] = $category;
        }

        return $out;
    }
}
