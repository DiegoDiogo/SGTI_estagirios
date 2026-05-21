<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login - gera token com Sanctum
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'senha' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->senha, $user->senha)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        // Verificar se usuário está ativo
        if (!$user->ativo) {
            return response()->json([
                'error' => 'Usuário desativado. Contate o administrador.'
            ], 403);
        }

        // 🔑 Cria o token (Sanctum)
        $deviceName = $request->input('device_name', 'api_access');
        $token = $user->createToken($deviceName)->plainTextToken;

        return response()->json([
            'success' => true,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
                'perfil' => $user->perfil,
                'setor' => $user->setor,
            ]
        ]);
    }

    /**
     * Logout - revoga o token atual
     */
    public function logout(Request $request)
    {
        // Revoga o token que está sendo usado na requisição
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout realizado com sucesso'
        ]);
    }

    /**
     * Retorna os dados do usuário autenticado
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * (Opcional) Revoga todos os tokens do usuário
     */
    public function logoutAllDevices(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Todos os dispositivos foram desconectados'
        ]);
    }

    /**
     * Esqueci minha senha - enviar email
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:usuarios,email'
        ], [
            'email.exists' => 'Não encontramos um usuário com este e-mail.'
        ]);
        
        $status = Password::sendResetLink(
            $request->only('email')
        );
        
        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => true,
                'message' => 'Link de redefinição de senha enviado para seu e-mail.'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'error' => 'Não foi possível enviar o link. Tente novamente mais tarde.'
        ], 400);
    }

    /**
     * Redefinir senha
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|exists:usuarios,email',
            'senha' => 'required|string|min:8|confirmed',
        ]);
        
        $status = Password::reset(
            $request->only('email', 'senha', 'senha_confirmation'),
            function ($user, $password) {
                $user->forceFill([
                    'senha' => Hash::make($password)
                ])->save();
            }
        );
        
        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'success' => true,
                'message' => 'Senha redefinida com sucesso! Faça login com sua nova senha.'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'error' => 'Token inválido ou expirado. Solicite um novo link de recuperação.'
        ], 400);
    }
}