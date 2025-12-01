<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

class RegisterCPT
{

    public static function register()
    {
        register_post_type(
            'vmbc_pos_order',
            [
                'label' => 'POS Orders',
                'public' => false,
                'show_ui' => true,
                'supports' => ['title'],
                'show_in_menu' => false
            ]
        );
    }
}
