<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;


class AdminAuthController extends Controller
{
  
    public function login(Request $request)
    {
     
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (!Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

      
        $user = Auth::guard('api')->user();

        // VERIFIER QUE C'EST UN ADMIN
        if ($user->role !== 'admin') {
            Auth::guard('api')->logout();
            return response()->json([
                'success' => false,
                'message' => 'Accès reserve aux administrateurs. Utilisez /api/login pour vous connecter.'
            ], 403);
        }

        // GÉNÉRER LE TOKEN
        $token = Auth::guard('api')->login($user);

        return response()->json([
            'success' => true,
            'message' => 'Connexion admin réussie',
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 3600,
            'admin' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ], 200);
    }
}
