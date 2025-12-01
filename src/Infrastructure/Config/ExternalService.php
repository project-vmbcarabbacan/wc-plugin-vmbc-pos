<?php

namespace VMBCPOS\Infrastructure\Config;

final class ExternalService
{

    public const CAP = 'manage_pos';
    public const PARENT_MENU = 'vmbc-pos';
    public const DEFAULT_IMAGE = 'https://placehold.co/600x400/EEE/31343C?font=lato&text=Product';

    public static function newRoles()
    {
        return [
            [
                'name' => 'POS Cashier',
                'role' => 'pos_cashier'
            ],
            [
                'name' => 'POS Team Leader',
                'role' => 'pos_team_leader'
            ],
            [
                'name' => 'POS Manager',
                'role' => 'pos_manager'
            ],
            [
                'name' => 'POS Accountant',
                'role' => 'pos_accountant'
            ],
        ];
    }
}
