<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa hak akses berdasarkan role pengguna.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // Memastikan pengguna sudah login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Memeriksa role pengguna
        if ($request->user()->role !== $role) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
