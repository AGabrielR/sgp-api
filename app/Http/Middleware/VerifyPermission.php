<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class VerifyPermission extends Middleware
{
    public function handle(Request $request, Closure $next, string $permission = null)
    {
        return $next($request);

        //TODO: implementar o restante do método quando estiver pronto
        if (!auth()->check()) {
            throw new AccessDeniedHttpException(__('exception.auth.no_auth'));
        }

        if (!$permission) {
            throw new AccessDeniedHttpException(__('exception.auth.no_permission'));
        }
    }
}
