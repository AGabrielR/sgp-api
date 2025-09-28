<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            Log::error($e->getMessage(), [
                'exception' => $e,
                'url'       => request()->fullUrl(),
                'user_id'   => auth()?->user()?->uuid,
            ]);
        });

    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof NotFoundHttpException) {
            return response()->json(
                [
                    'message' => __('exception.resource.not_found'),
                ],
                ResponseAlias::HTTP_NOT_FOUND);
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return response()->json(
                [
                    'message' => __('exception.resource.method_not_allowed'),
                ],
                ResponseAlias::HTTP_METHOD_NOT_ALLOWED,
            );
        }

        if ($e instanceof UnprocessableEntityHttpException) {
            return response()->json(
                [
                    'message'          => __('exception.validation.failed'),
                    'validation_error' => $e->getMessage(),
                ],
                ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        if ($e instanceof AccessDeniedHttpException) {
            return response()->json(
                [
                    'message' => $e->getMessage(),
                ],
                ResponseAlias::HTTP_FORBIDDEN,
            );
        }
        return parent::prepareJsonResponse($request, $e);
    }
}
