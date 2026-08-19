<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect('/login')->with('error', 'Tài khoản của bạn đã bị vô hiệu hóa.');
        }

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        return response()->view('errors.403', [
            'userRole' => $user->role,
            'requiredRoles' => implode(', ', $roles)
        ], 403);
    }
}
