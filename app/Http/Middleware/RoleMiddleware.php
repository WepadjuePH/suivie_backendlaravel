<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {

        // Vérifier si l'utilisateur est connecté
        if (!auth()->guard('api')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        // Récupérer l'utilisateur connecté
        $user = auth()->guard('api')->user();

        // Vérifier si l'utilisateur a le bon rôle
        if ($user->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Rôle requis : ' . $role
            ], 403); // 403 = Forbidden
        }
        return $next($request);
    }
}
