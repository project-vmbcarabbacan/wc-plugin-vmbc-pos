<?php

namespace VMBCPOS\Infrastructure\Exceptions;

use DomainException;
use VMBCPOS\Application\Exceptions\ApplicationException;

class ExceptionHandler
{
    public static function handle(\Throwable $e)
    {
        // in case error comes to picture. Log it
        error_log("[VMBCPOS ERROR] " . $e->getMessage());

        if ($e instanceof DomainException) {
            wp_send_json_error([
                'type' => 'domain_error',
                'message' => $e->getMessage()
            ], 400);
        }

        if ($e instanceof ApplicationException) {
            wp_send_json_error([
                'type' => 'application_error',
                'message' => $e->getMessage()
            ], 500);
        }

        // unknown error (fallback)
        wp_send_json_error([
            'type' => 'unknown_error',
            'message' => 'Unexpected system error. Please try again.',
        ], 500);
    }
}
