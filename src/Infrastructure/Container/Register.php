<?php

namespace VMBCPOS\Infrastructure\Container;

use VMBCPOS\Application\UseCases\CreateOrderUseCase;
use VMBCPOS\Domain\Repositories\OrderRepositoryInterface;
use VMBCPOS\Domain\Repositories\ProductRepositoryInterface;
use VMBCPOS\Application\UseCases\ProductsUseCase;
use VMBCPOS\Application\UseCases\SearchProductUseCase;
use VMBCPOS\Domain\Repositories\CategoryRepositoryInterface;
use VMBCPOS\Domain\Services\PosService;
use VMBCPOS\Infrastructure\Repositories\CategoryRepository;
use VMBCPOS\Infrastructure\Repositories\ProductRepository;
use VMBCPOS\Infrastructure\Repositories\OrderRepository;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterApis;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterRoutes;
use VMBCPOS\Presentation\Controllers\CategoryController;
use VMBCPOS\Presentation\Controllers\ProductController;
use VMBCPOS\Presentation\Controllers\CartController;

return function (Container $container) {

    // Repository
    $container->singleton(CategoryRepositoryInterface::class, function () {
        return new CategoryRepository();
    });

    $container->singleton(ProductRepositoryInterface::class, function () {
        return new ProductRepository();
    });

    $container->singleton(OrderRepositoryInterface::class, function () {
        return new OrderRepository();
    });

    // Services
    $container->singleton(PosService::class, function ($c) {
        return new PosService(
            $c->make(CategoryRepositoryInterface::class),
            $c->make(ProductRepositoryInterface::class),
            $c->make(OrderRepositoryInterface::class)
        );
    });

    // UseCases
    $container->singleton(ProductsUseCase::class, function ($c) {
        return new ProductsUseCase(
            $c->make(PosService::class)
        );
    });
    $container->singleton(SearchProductUseCase::class, function ($c) {
        return new SearchProductUseCase(
            $c->make(PosService::class)
        );
    });
    $container->singleton(CreateOrderUseCase::class, function ($c) {
        return new CreateOrderUseCase(
            $c->make(PosService::class)
        );
    });

    // Controllers
    $container->singleton(ProductController::class, function () {
        return new ProductController();
    });

    $container->singleton(CategoryController::class, function () {
        return new CategoryController();
    });

    $container->singleton(CartController::class, function () {
        return new CartController();
    });

    // registers
    $container->singleton(RegisterRoutes::class, function ($c) {
        return new RegisterRoutes(
            $c->make(ProductController::class),
            $c->make(CategoryController::class),
            $c->make(CartController::class),
        );
    });


    $container->singleton(RegisterApis::class, function () {
        return new RegisterApis();
    });
};
