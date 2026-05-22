<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    /**
     * Emprestar ativo
     */
    public function emprestar(Request $request, int $id)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'data_prevista_devolucao' => 'nullable|date|after:today'
        ]);

        //$emprestimo = $this->ativoService->emprestar($id);

        return response()->json([
            'success' => true,
            'message' => 'Ativo emprestado com sucesso',
            //'data' => $emprestimo
        ]);
    }

    /**
     * Devolver ativo
     */
    public function devolver(int $id)
    {
        //$ativo = $this->ativoService->devolver($id);

        return response()->json([
            'success' => true,
            'message' => 'Ativo devolvido com sucesso',
            //'data' => new AtivoResource($ativo)
        ]);
    }
}
