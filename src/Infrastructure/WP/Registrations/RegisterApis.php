<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

use VMBCPOS\Infrastructure\Config\ApiService;
use WC_Tax;

class RegisterApis
{

    public static function register($hook)
    {
        $pages = [
            'pos_page_vmbc-pos-counter' => 'main-counter'
        ];

        if (!isset($pages[$hook])) return;

        $entry = $pages[$hook];

        $path = plugin_dir_url(__FILE__) . "src/Presentation/dis/assets/$entry.js";

        wp_enqueue_script(
            ApiService::VUE_ID_COUNTER,
            $path,
            [],
        );

        $rates = WC_Tax::get_rates(strtolower(str_replace(' ', '-', ApiService::POS_TAX)));
        $rate = array_values($rates)[0]['rate'];

        wp_localize_script(
            ApiService::VUE_ID_COUNTER,
            ApiService::VUE_ID_COUNTER_SETTING,
            [
                'rest_url'  => esc_url_raw(rest_url(ApiService::VMBC_URL)),
                'nonce'     => wp_create_nonce('wp_rest'),
                'currency'  => get_woocommerce_currency_symbol(),
                'pos_vat'       => $rate
            ]
        );
    }
}
