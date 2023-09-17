<?php

namespace App\Http\Controllers;

use App\Http\Resources\ResourceCollectionAbstract;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use \Exception;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{

    const DEFAULT_HEADERS = [
        'Content-Type'                 => 'application/json',
        'Access-Control-Allow-Origin'  => '*',
        'Access-Control-Allow-Methods' => "PUT, POST, DELETE, GET, OPTIONS",
        'Access-Control-Allow-Headers' => "Accept, Authorization, Content-Type"
    ];

    use AuthorizesRequests, ValidatesRequests;

    protected function buildSuccessResponse(string $message, mixed $data = [], int $statusCode = 200, array $headers = []): JsonResponse
    {
        $headers = array_merge($headers, self::DEFAULT_HEADERS);

        $response = [
            'message' => $message,
            'data'    => $data,
        ];

        if ($data instanceof ResourceCollectionAbstract) {
            $data->additional([
                'message' => $message,
            ]);
            $response = $data;
        }

        $response = json_encode($response);

        return JsonResponse::fromJsonString($response, $statusCode, $headers);
    }

    protected function buildErrorResponse(string|Exception $message, int $statusCode = 500, array $headers = []): JsonResponse
    {
        if ($message instanceof Exception) {
            $message = $message->getMessage();
        }

        $headers = array_merge($headers, self::DEFAULT_HEADERS);

        $response = [
            'message' => $message,
        ];

        $response = json_encode($response);

        return JsonResponse::fromJsonString($response, $statusCode, $headers);
    }
}
