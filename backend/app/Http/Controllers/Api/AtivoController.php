<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Ativo\AtivoDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ativo\StoreAtivoRequest;
use App\Http\Requests\Ativo\UpdateAtivoRequest;
use App\Http\Resources\AtivoResource;
use App\DTOs\Ativo\UpdateAtivoDTO;
use App\DTOs\Ativo\AtivoFiltersDTO;
use App\Jobs\Ativo\ProcessAtivoImport;
use App\Services\AtivoService;
use App\Models\Ativo;
use App\Models\LogVisualizacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AtivoController extends Controller
{
    public function __construct(
        private AtivoService $ativoService
    ) {}

    /**
     * Listar ativos com filtros
     */
    public function index(Request $request)
    {
        // Usando DTO para filtros
        $filters = AtivoFiltersDTO::fromRequest($request);

        // Buscar ativos via Service
        $ativos = $this->ativoService->listar($filters);

        // Retornar como Resource
        return AtivoResource::collection($ativos);
    }

    /**
     * Mostrar um ativo específico
     */
    public function show(Request $request, int $id)
    {
        // Buscar ativo via Service
        $ativo = $this->ativoService->buscar($id);

        // Registrar visualização
        LogVisualizacao::create([
            'usuario_id' => Auth::id(),
            'tipo_alvo' => 'ativo',
            'alvo_id' => $ativo->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Retornar como Resource
        return new AtivoResource($ativo);
    }

    /**
     * Criar novo ativo
     */
    public function store(StoreAtivoRequest $request)
    {
        // Converter Request para DTO
        $dto = AtivoDTO::fromRequest($request);

        // Criar ativo via Service
        $ativo = $this->ativoService->criar($dto, $request->user());

        // Retornar como Resource com status 201
        return (new AtivoResource($ativo))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Atualizar ativo
     */
    public function update(UpdateAtivoRequest $request, int $id)
    {
        // Converter Request para DTO de atualização
        $dto = UpdateAtivoDTO::fromRequest($request);

        // Atualizar ativo via Service
        $ativo = $this->ativoService->atualizar($id, $dto, $request->user());

        // Retornar como Resource
        return new AtivoResource($ativo);
    }

    /**
     * Remover ativo (soft delete)
     */
    public function destroy(Request $request, int $id)
    {
        // Remover ativo via Service (já contém autorização e validações)
        $this->ativoService->remover($id, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Ativo removido com sucesso'
        ]);
    }

    /**
     * Restaurar ativo removido
     */
    public function restore(int $id)
    {
        $ativo = $this->ativoService->restaurar($id);

        return response()->json([
            'success' => true,
            'message' => 'Ativo restaurado com sucesso',
            'data' => new AtivoResource($ativo)
        ]);
    }

    /**
     * Emprestar ativo
     */
    public function emprestar(Request $request, int $id)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'data_prevista_devolucao' => 'nullable|date|after:today'
        ]);

        $emprestimo = $this->ativoService->emprestar(
            $id,
            $request->usuario_id,
            $request->data_prevista_devolucao
        );

        return response()->json([
            'success' => true,
            'message' => 'Ativo emprestado com sucesso',
            'data' => $emprestimo
        ]);
    }

    /**
     * Devolver ativo
     */
    public function devolver(int $id)
    {
        $ativo = $this->ativoService->devolver($id);

        return response()->json([
            'success' => true,
            'message' => 'Ativo devolvido com sucesso',
            'data' => new AtivoResource($ativo)
        ]);
    }

    /**
     * Estatísticas de ativos
     */
    public function estatisticas()
    {
        $estatisticas = $this->ativoService->getEstatisticas();

        return response()->json([
            'success' => true,
            'data' => $estatisticas
        ]);
    }

    // No Controller
    public function importar(Request $request)
    {
        $dados = $this->parseExcel($request->file('excel'));

        // Job na fila (processamento assíncrono)
        ProcessAtivoImport::dispatch($dados, Auth::id());

        return response()->json([
            'message' => 'Importação iniciada em segundo plano'
        ]);
    }
}
