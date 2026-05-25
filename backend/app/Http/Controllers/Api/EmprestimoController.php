<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Emprestimo\StoreEmprestimoRequest;
use App\Http\Requests\Emprestimo\UpdateEmprestimoRequest;
use App\Services\EmprestimoService;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    public function __construct(private EmprestimoService $emprestimoService) {}

    public function index(Request $request) {}

    /**
     * Mostrar um emprestimo específico
     */
    public function show(Request $request, int $id) {}

    /**
     * Criar novo emprestimo
     */
    public function store(StoreEmprestimoRequest $request) {}

    /**
     * Atualizar emprestimo
     */
    public function update(UpdateEmprestimoRequest $request, int $id) {}

    /**
     * Remover emprestimo (soft delete)
     */
    public function destroy(Request $request, int $id) {}
    /**
     * Emprestar emprestimo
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
     * Devolver emprestimo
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
