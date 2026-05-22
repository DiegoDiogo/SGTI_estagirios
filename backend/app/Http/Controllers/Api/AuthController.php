<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Login - gera token com Sanctum
     */
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->senha, $user->senha)) {
            Log::warning('Tentativa de login falha', [
                'email' => $request->email,
                'ip' => $request->ip()
            ]);
            
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        // Verificar se usuário está ativo
        if (!$user->ativo) {
            Log::warning('Tentativa de login de usuário desativado', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Usuário desativado. Contate o administrador.'
            ], 403);
        }

        // 🔑 Cria o token (Sanctum)
        $deviceName = $request->input('device_name', 'api_access');
        $token = $user->createToken($deviceName)->plainTextToken;

        Log::info('Login realizado com sucesso', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
            'device' => $deviceName
        ]);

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
        $user = $request->user();
        $user->currentAccessToken()->delete();
        
        Log::info('Logout realizado', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip()
        ]);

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
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Usuário não autenticado'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
                'perfil' => $user->perfil,
                'setor' => $user->setor,
                'telefone' => $user->telefone,
                'ativo' => $user->ativo,
            ]
        ]);
    }

    /**
     * Revoga todos os tokens do usuário (logout de todos dispositivos)
     */
    public function logoutAllDevices(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();
        
        Log::warning('Logout de todos dispositivos', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip()
        ]);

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
            'email' => 'required|email|max:255|exists:usuarios,email'
        ], [
            'email.exists' => 'Não encontramos um usuário com este e-mail.'
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            Log::info('Link de reset de senha enviado', [
                'email' => $request->email,
                'ip' => $request->ip()
            ]);
            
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
            'email' => 'required|email|max:255|exists:usuarios,email',
            'senha' => 'required|string|min:8|max:255|confirmed',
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
            Log::info('Senha redefinida com sucesso', [
                'email' => $request->email,
                'ip' => $request->ip()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Senha redefinida com sucesso! Faça login com sua nova senha.'
            ]);
        }

        Log::warning('Tentativa de reset de senha com token inválido', [
            'email' => $request->email,
            'ip' => $request->ip()
        ]);

        return response()->json([
            'success' => false,
            'error' => 'Token inválido ou expirado. Solicite um novo link de recuperação.'
        ], 400);
    }
}