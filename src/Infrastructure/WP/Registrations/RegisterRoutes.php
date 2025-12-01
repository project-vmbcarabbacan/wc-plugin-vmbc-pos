<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

use VMBCPOS\Infrastructure\Config\ApiService;
use VMBCPOS\Infrastructure\Config\ExternalService;

class RegisterRoutes
{


    public function __construct(
        private $productController,
        private $categoryController,
        private $cartController
    ) {}

    public function register()
    {

        $hasAccess = current_user_can(ExternalService::CAP);

        register_rest_route(
            ApiService::VMBC_URL,
            '/products',
            [
                'methods'                => 'POST',
                'callback'              => [$this->productController, 'products'],
                'permission_callback'   => function () use ($hasAccess) {
                    return $hasAccess;
                }
            ]
        );

        register_rest_route(
            ApiService::VMBC_URL,
            '/products/search',
            [
                'methods'                => 'POST',
                'callback'              => [$this->productController, 'productSearch'],
                'permission_callback'   => function () use ($hasAccess) {
                    return $hasAccess;
                }
            ]
        );

        register_rest_route(
            ApiService::VMBC_URL,
            '/create-order',
            [
                'methods'                => 'POST',
                'callback'              => [$this->cartController, 'createOrder'],
                'permission_callback'   => function () use ($hasAccess) {
                    return $hasAccess;
                }
            ]
        );

        register_rest_route(
            ApiService::VMBC_URL,
            '/categories',
            [
                'methods' => 'GET',
                'callback' => [$this->categoryController, 'categories'],
                'permission_callback' => function () use ($hasAccess) {
                    return $hasAccess;
                }
            ]
        );
    }
}
