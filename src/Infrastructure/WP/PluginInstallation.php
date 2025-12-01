<?php

namespace VMBCPOS\Infrastructure\WP;

use VMBCPOS\Domain\Services\CategoryService;
use VMBCPOS\Infrastructure\Repositories\CategoryRepository;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterAdditionalWCSetup;
use VMBCPOS\Presentation\Controllers\CategoryController;
use VMBCPOS\Presentation\Controllers\ProductController;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterCPT;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterRoles;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterMenus;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterCDN;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterApis;
use VMBCPOS\Infrastructure\WP\Registrations\RegisterRoutes;

class PluginInstallation
{

    protected $file;

    public function __construct($file)
    {
        $this->file = $file;
    }

    public function run()
    {
        add_action('init', array(RegisterCPT::class, 'register'));
        add_action('init', array(RegisterRoles::class, 'register'));
        add_action('woocommerce_init', array(RegisterAdditionalWCSetup::class, 'register'));
        add_action('admin_enqueue_scripts', array(RegisterCDN::class, 'register'));
        add_action('admin_menu', array(RegisterMenus::class, 'register'));
        add_action('admin_enqueue_scripts', array(RegisterMenus::class, 'deleteParent'));
        add_action('admin_enqueue_scripts', array(RegisterMenus::class, 'vueMenu'));
        add_action('admin_enqueue_scripts', array(RegisterApis::class, 'register'));
        add_action('rest_api_init', function () {
            global $vmbcPos;

            $route = $vmbcPos->make(RegisterApis::class);
            $route->register(__FILE__);
        });
        add_action('rest_api_init', function () {
            global $vmbcPos;

            $route = $vmbcPos->make(RegisterRoutes::class);
            $route->register();
        });
    }
}
