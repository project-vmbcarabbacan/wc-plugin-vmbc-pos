<?php

namespace VMBCPOS\Presentation\Controllers;

use VMBCPOS\Application\DTOs\CreateOrderDTO;
use VMBCPOS\Application\UseCases\CreateOrderUseCase;
use VMBCPOS\Infrastructure\Exceptions\ExceptionHandler;
use WP_REST_Request;
use WP_Error;

class CartController
{

    public function createOrder(WP_REST_Request $request)
    {
        global $vmbcPos;
        $useCase = $vmbcPos->make(CreateOrderUseCase::class);

        try {
            $body = $request->get_json_params();
            if (empty($body['items'])) return new WP_Error('invalid', 'cart is empty', ['status' => 400]);

            $user = wp_get_current_user();

            if ($user->ID === 0) {
                return new WP_Error(
                    'not_logged_in',
                    'You must be logged in to place an order',
                    ['status' => 401]
                );
            }

            $dto = new CreateOrderDTO(
                cashierId: $user->ID,
                items: $body['items'],
                createWC: ($body['create_wc'] ?? false)
            );

            $receipt = $useCase->execute($dto);

            $data = [
                'receipt'   => $receipt,
                'name'      => $user->display_name
            ];


            wp_send_json_success($data);
        } catch (\Throwable $e) {
            ExceptionHandler::handle($e);
        }
    }
}
