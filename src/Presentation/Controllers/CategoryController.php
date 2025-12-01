<?php

namespace VMBCPOS\Presentation\Controllers;

use VMBCPOS\Domain\Services\PosService;
use VMBCPOS\Infrastructure\Exceptions\ExceptionHandler;

class CategoryController
{

    public function categories()
    {
        global $vmbcPos;
        $pos = $vmbcPos->make(PosService::class);

        try {
            $out = array_map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'image' => $category->image,
                    'children' => $category->children
                ];
            }, $pos->categories());

            wp_send_json_success($out);
        } catch (\Throwable $e) {
            ExceptionHandler::handle($e);
        }
    }
}
