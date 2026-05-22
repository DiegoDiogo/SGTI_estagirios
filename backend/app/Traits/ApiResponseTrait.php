<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    /**
     * Resposta de sucesso
     *
     * @param mixed $data Dados a serem retornados
     * @param string|null $message Mensagem opcional
     * @param int $code Status HTTP (padrão 200)
     */
    protected function success(mixed $data, ?string $message = null, int $code = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'data' => $data
        ];
        
        if ($message !== null) {
            $response['message'] = $message;
        }
        
        if (config('app.debug')) {
            $response['meta'] = [
                'timestamp' => now()->toISOString(),
                'method' => request()->method(),
                'path' => request()->path(),
                'duration_ms' => round((microtime(true) - LARAVEL_START) * 1000)
            ];
        }
        
        return response()->json($response, $code);
    }

    /**
     * Resposta de erro
     *
     * @param string $message Mensagem de erro
     * @param int $code Status HTTP (padrão 400)
     * @param array|null $details Detalhes adicionais (debug)
     */
    protected function error(string $message, int $code = 400, ?array $details = null): JsonResponse
    {
        $response = [
            'success' => false,
            'error' => $message
        ];
        
        if (config('app.debug') && $details !== null) {
            $response['debug'] = $details;
        }
        
        return response()->json($response, $code);
    }
}