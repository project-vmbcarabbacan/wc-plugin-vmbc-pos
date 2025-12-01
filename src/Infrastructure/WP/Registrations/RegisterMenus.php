<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

use VMBCPOS\Infrastructure\Config\ExternalService;
use VMBCPOS\Infrastructure\Config\ApiService;

class RegisterMenus
{

    public static function register()
    {
        // parent menu
        add_menu_page(
            'POS System',
            'POS',
            ExternalService::CAP,
            ExternalService::PARENT_MENU,
            function () {
                echo '<div id="vmbc-pos"></div>';
            },
            'dashicons-cart',
            56
        );

        // sub menus
        add_submenu_page(
            ExternalService::PARENT_MENU,
            'Counter',
            'Counter',
            ExternalService::CAP,
            ApiService::VUE_ID_COUNTER,
            function () {
                echo '<div id="' . ApiService::VUE_ID_COUNTER . '" />';
            }
        );
    }

    public static function deleteParent()
    {
        remove_submenu_page(ExternalService::PARENT_MENU, ExternalService::PARENT_MENU);
    }

    public static function vueMenu($hook)
    {
        $plugin_dir = plugin_dir_url(__FILE__);

        $pages = [
            'pos_page_vmbc-pos-counter' => 'main-counter'
        ];

        if (!isset($pages[$hook])) return;

        $entry = $pages[$hook];

        // JS
        wp_enqueue_script(
            "vmbc-pos-$entry",
            $plugin_dir . "../../../Presentation/dist/assets/$entry.js",
            [],
            null,
            true
        );

        // Add type="module"
        add_filter('script_loader_tag', function ($tag, $handle) use ($entry) {
            if ($handle === "vmbc-pos-$entry") {
                return str_replace('<script ', '<script type="module" ', $tag);
            }
            return $tag;
        }, 10, 2);

        // CSS (optional)
        $css_file = plugin_dir_path(__FILE__) . "../../../Presentation/dist/assets/$entry.css";
        if (file_exists($css_file)) {
            wp_enqueue_style("vmbc-pos-$entry-style", $plugin_dir . "../../../Presentation/dist/assets/$entry.css");
        }
    }
}
