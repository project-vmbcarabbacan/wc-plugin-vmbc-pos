<?php

namespace VMBCPOS\Infrastructure\WP\Registrations;

use VMBCPOS\Infrastructure\Config\ExternalService;

class RegisterRoles
{

    public static function register()
    {
        $admin = get_role('administrator');
        if ($admin && !$admin->has_cap(ExternalService::CAP)) $admin->add_cap(ExternalService::CAP);

        foreach (ExternalService::newRoles() as $role) {
            if (!get_role($role['role'])) {
                add_role(
                    $role['role'],
                    $role['name'],
                    [
                        'read'                  => true,
                        ExternalService::CAP    => true
                    ]
                );
            }
        }
    }
}
