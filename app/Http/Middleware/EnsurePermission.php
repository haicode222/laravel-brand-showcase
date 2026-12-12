<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * Ensure the authenticated admin/editor holds all required RBAC permissions.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if ($user === null) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponse::error(
                    'Bạn chưa đăng nhập hoặc token không hợp lệ.',
                    Response::HTTP_UNAUTHORIZED,
                );
            }

            return redirect()->guest(route('admin.login'));
        }

        foreach ($permissions as $permission) {
            if (! $user->hasPermission($permission)) {
                throw new AuthorizationException('Bạn không có quyền thực hiện thao tác này.');
            }
        }

        return $next($request);
    }
}
