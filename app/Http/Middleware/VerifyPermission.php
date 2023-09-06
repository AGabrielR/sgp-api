<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class VerifyPermission
{
    public function handle(Request $request, Closure $next, string $permission = null)
    {
        if (!$permission) {
            throw new AccessDeniedHttpException(__('exception.auth.no_permission'));
        }

        $permissionArray = explode('.', $permission);

        $module = $permissionArray[0];
        $modulePermission = $permissionArray[1];

        if (!$module || !$modulePermission) {
            throw new AccessDeniedHttpException(__('exception.auth.no_permission'));
        }

        $permissions = getRedisSession()['permissions'];

        if (in_array($modulePermission, $permissions[$module] ?? [])) {
            return $next($request);
        }

        throw new UnauthorizedHttpException('', __('exception.auth.no_permission'));
    }
}
