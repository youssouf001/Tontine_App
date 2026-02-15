<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $user = $request->user();
        
        Log::info('CheckRole Middleware:', [
            'user' => $user ? [
                'id' => $user->id,
                'email' => $user->email,
                'roles' => $user->getRoleNames()->toArray()
            ] : null,
            'required_role' => $role,
            'has_role' => $user ? $user->hasRole($role) : false
        ]);

        if (!$user || !$user->hasRole($role)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}