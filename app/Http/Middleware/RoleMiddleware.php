<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Debug: log informasi
        \Log::info('RoleMiddleware triggered', [
            'user_id' => Auth::id(),
            'user_role' => Auth::user()?->role,
            'required_roles' => $roles,
            'path' => $request->path()
        ]);

        if (!Auth::check()) {
            \Log::warning('User not authenticated');
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Debug user data
        \Log::info('User data', [
            'id' => $user->id,
            'name' => $user->name,
            'role' => $user->role,
            'email' => $user->email
        ]);

        if (!in_array($user->role, $roles)) {
            \Log::warning('Access denied', [
                'user_role' => $user->role,
                'required_roles' => $roles
            ]);
            abort(403, 'Unauthorized. Your role: ' . $user->role . ' | Required: ' . implode(', ', $roles));
        }

        \Log::info('Access granted');
        return $next($request);
    }
}