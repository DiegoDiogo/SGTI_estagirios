<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Verificar se o usuário está autenticado
        if (!Auth::check()) {
            return response()->json([
                'error' => 'Não autenticado'
            ], 401);
        }

        $user = Auth::user();

        // Verificar se o perfil do usuário está entre os permitidos
        if (!in_array($user->perfil, $roles)) {
            return response()->json([
                'error' => 'Sem permissão para acessar este recurso',
                'required_roles' => $roles,
                'user_role' => $user->perfil
            ], 403);
        }

        return $next($request);
    }
}