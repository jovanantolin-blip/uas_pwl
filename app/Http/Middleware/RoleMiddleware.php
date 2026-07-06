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
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $userRole = strtolower(trim($user->role ?? 'guest'));
        $allowedRoles = array_map('strtolower', array_map('trim', $roles));

        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Akses Ditolak: Peran (' . $userRole . ') Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
