<?php

namespace VMBCPOS\Infrastructure\Repositories;

use VMBCPOS\Domain\Repositories\ProductRepositoryInterface;
use VMBCPOS\Domain\ValueObjects\ID;

class ProductRepository implements ProductRepositoryInterface
{
    public function getProductsByCategorySlug(string $slug)
    {
        $data = [
            'status'    => 'publish',
            'limit'     => -1,
            'parent'   => 0,
        ];

        // if selected category is not all products
        if (!empty($slug)) $data['category'] = array($slug);

        return wc_get_products($data);
    }

    public function getProductById(ID $product_id)
    {
        return wc_get_product($product_id->value());
    }

    public function searchProducts(string $search)
    {
        global $wpdb;

        $like = '%' . $wpdb->esc_like($search) . '%';
        error_log(json_encode($like));
        $results = $wpdb->get_col($wpdb->prepare("
            SELECT DISTINCT p.ID
            FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE p.post_type = 'product'
            AND p.post_status = 'publish'
            AND (
                    p.post_title LIKE %s
                OR p.post_excerpt LIKE %s
                OR p.post_content LIKE %s
                OR (pm.meta_key = '_sku' AND pm.meta_value LIKE %s)
            )
        ", $like, $like, $like, $like));

        error_log(json_encode($results));

        return $results;
    }
}
