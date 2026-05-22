<?php

namespace App\Services;

use App\DTOs\Ativo\AtivoDTO;
use App\DTOs\Ativo\UpdateAtivoDTO;
use App\DTOs\Ativo\AtivoFiltersDTO;
use App\Models\Ativo;
use App\Repositories\Contracts\AtivoRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AtivoService
{
    public function __construct(
        private AtivoRepositoryInterface $repository  // ← Repository injetado
    ) {}

    /**
     * Listar ativos com filtros
     */
    public function listar(AtivoFiltersDTO $filters)
    {
        $filtersArray = [
            'categoria' => $filters->categoria,
            'situacao' => $filters->situacao,
            'localizacao' => $filters->localizacao,
            'busca' => $filters->busca,
            'order_by' => $filters->orderBy,
            'order_direction' => $filters->orderDirection,
        ];

        return $this->repository->getWithFilters($filtersArray, $filters->perPage);
    }

    /**
     * Buscar ativo por ID
     */
    public function buscar(int $id): ?Ativo
    {
        return $this->repository->find($id);
    }

    /**
     * Buscar por número de série
     */
    public function buscarPorNumeroSerie(string $numeroSerie): ?Ativo
    {
        return $this->repository->findByNumeroSerie($numeroSerie);
    }

    /**
     * Criar novo ativo
     */
    public function criar(AtivoDTO $dto, ?User $usuario = null): Ativo
    {
        // Validação de negócio usando repository
        if ($this->repository->numeroSerieExiste($dto->numeroSerie)) {
            throw new \Exception('Número de série já cadastrado');
        }

        DB::beginTransaction();

        try {
            $ativo = $this->repository->create($dto->toArray());

            Log::info('Ativo criado', [
                'id' => $ativo->id,
                'numero_serie' => $ativo->numero_serie,
                'criado_por' => $usuario?->id ?? $dto->createdBy
            ]);

            DB::commit();
            return $ativo;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao criar ativo: ' . $e->getMessage());
        }
    }

    /**
     * Atualizar ativo
     */
    public function atualizar(int $id, UpdateAtivoDTO $dto, ?User $usuario = null): Ativo
    {
        $ativo = $this->repository->find($id);

        if (!$ativo) {
            throw new \Exception('Ativo não encontrado');
        }

        // Validação usando repository
        if ($dto->numeroSerie && $dto->numeroSerie !== $ativo->numero_serie) {
            if ($this->repository->numeroSerieExiste($dto->numeroSerie, $id)) {
                throw new \Exception('Número de série já está sendo usado');
            }
        }

        DB::beginTransaction();

        try {
            $this->repository->update($ativo, $dto->toArray());

            Log::info('Ativo atualizado', [
                'id' => $ativo->id,
                'usuario' => $usuario?->id
            ]);

            DB::commit();
            return $ativo->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao atualizar ativo: ' . $e->getMessage());
        }
    }

    /**
     * Remover ativo
     */
    public function remover(int $id, User $usuario): void
    {
        $ativo = $this->repository->find($id);

        if (!$ativo) {
            throw new \Exception('Ativo não encontrado');
        }

        if ($ativo->situacao === 'emprestado') {
            throw new \Exception('Não é possível remover ativo emprestado');
        }

        DB::beginTransaction();

        try {
            $this->repository->delete($ativo);

            Log::warning('Ativo removido', [
                'id' => $ativo->id,
                'removido_por' => $usuario->id
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao remover ativo');
        }
    }

    /**
     * Obter estatísticas
     */
    public function getEstatisticas(): array
    {
        return [
            'total' => $this->repository->count(),
            'disponiveis' => $this->repository->countBySituacao('disponivel'),
            'emprestados' => $this->repository->countBySituacao('emprestado'),
            'manutencao' => $this->repository->countBySituacao('manutencao'),
            'descartados' => $this->repository->countBySituacao('descartado'),
            'por_categoria' => [
                'hardware' => $this->repository->countByCategoria('hardware'),
                'software' => $this->repository->countByCategoria('software'),
                'periferico' => $this->repository->countByCategoria('periferico'),
                'rede' => $this->repository->countByCategoria('rede'),
            ],
        ];
    }

    public function restaurar(int $id): Ativo
    {
        $ativo = Ativo::withTrashed()->findOrFail($id);

        // Verifica se está deletado
        if (!$ativo->trashed()) {
            throw new \Exception('Este ativo não está deletado');
        }

        // Restaura
        $this->repository->restore($ativo);

        return $ativo;
    }

    public function emprestar(int $id) {
        $ativo = $this->repository->find($id);

        print_r($ativo);die;
    }


    public function devolver(int $id): void {}


    // ... outros métodos
}
