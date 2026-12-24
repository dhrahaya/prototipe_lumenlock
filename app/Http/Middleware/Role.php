<?php
namespace App\Http\Middleware;

class Role
{
    public function handle($request, \Closure $next, string $role)
    {
        abort_unless($request->user()?->role === $role, 403, 'Akses ditolak untuk peran ini.');
        return $next($request);
    }
}
