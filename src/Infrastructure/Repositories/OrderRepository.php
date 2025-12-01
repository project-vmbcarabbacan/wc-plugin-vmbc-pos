<?php

namespace VMBCPOS\Infrastructure\Repositories;

use VMBCPOS\Domain\Entities\Order;
use VMBCPOS\Domain\Repositories\OrderRepositoryInterface;
use VMBCPOS\Infrastructure\Config\ApiService;

class OrderRepository implements OrderRepositoryInterface
{
    public function save(Order $order)
    {
        $post_id = wp_insert_post([
            'post_title' => ApiService::POST_TITLE,
            'post_type' => ApiService::POST_TYPE,
            'post_status' => ApiService::POST_STATUS,
            'post_author' => $order->cashierId
        ]);

        if (is_wp_error($post_id)) throw new \Exception('Failed to save');
        update_post_meta($post_id, '_pos_items', wp_json_encode($order->items));
        update_post_meta($post_id, '_pos_total', $order->total);

        return (int) $post_id;
    }
}
