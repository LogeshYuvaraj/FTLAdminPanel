<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Session::get('api_user');

        if (!$user) {
            return redirect()->route('login');
        }

        // match by role_name (recommended)
        if (isset($user['role_name'])) {

            if (!in_array($user['role_name'], $roles)) {
                abort(403, 'Unauthorized');
            }
        } else {
            abort(403, 'Role not found');
        }

        return $next($request);
    }
}
