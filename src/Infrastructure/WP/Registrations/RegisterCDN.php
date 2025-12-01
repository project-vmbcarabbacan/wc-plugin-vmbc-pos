<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

class RegisterCDN
{
    public static function register()
    {
        wp_enqueue_script(
            'bootstrap-js',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
            array('jquery'),
            '5.3.8',
            true
        );
        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css',
            array(),
            null
        );
        wp_enqueue_style(
            'bootstrap-css',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
            array(),
            '5.3.8'
        );
    }
}
