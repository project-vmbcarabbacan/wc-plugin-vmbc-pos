<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

use VMBCPOS\Infrastructure\Config\ApiService;
use WC_Tax;

class RegisterAdditionalWCSetup
{
    public static function register()
    {

        if (get_option('woocommerce_calc_taxes') !== 'yes') {
            update_option('woocommerce_calc_taxes', 'yes');
        }

        $tax_class = ApiService::POS_TAX;
        $current = get_option('woocommerce_tax_classes', '');
        $classes = array_filter(array_map('trim', explode("\n", $current)));

        if (!in_array($tax_class, $classes)) {
            $classes[] = $tax_class;
            update_option('woocommerce_tax_classes', implode("\n", $classes));

            delete_transient('wc_tax_classes');
        }

        $tax_classes = WC_Tax::get_tax_classes(true);
        if (!in_array($tax_class, $tax_classes)) {
            WC_Tax::create_tax_class($tax_class, strtolower(str_replace(' ', '-', $tax_class)));
        }

        global $wpdb;

        $slug = sanitize_title($tax_class);
        // Check if tax rate already exists for this class
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT tax_rate_id FROM {$wpdb->prefix}woocommerce_tax_rates WHERE tax_rate_class = %s LIMIT 1",
            $slug
        ));

        if (!$existing) {
            // Insert default 5% tax rate for POS Tax
            WC_Tax::_insert_tax_rate([
                'tax_rate_country'  => '',        // blank = all countries
                'tax_rate_state'    => '',        // blank = all states
                'tax_rate'          => '5',       // 5% tax
                'tax_rate_name'     => $tax_class,
                'tax_rate_priority' => 0,
                'tax_rate_compound' => 0,
                'tax_rate_shipping' => 0,
                'tax_rate_order'    => 0,
                'tax_rate_class'    => $slug,     // match sanitized name
            ]);
        }
    }
}
