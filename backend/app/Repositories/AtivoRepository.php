<?php

namespace App\Repositories;

use App\Models\Ativo;
use App\Models\Emprestimo;
use App\Repositories\Contracts\AtivoRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AtivoRepository implements AtivoRepositoryInterface
{
    /**
     * Buscar ativo por ID
     */
    public function find(int $id): ?Ativo
    {
        return Ativo::with(['createdBy', 'emprestimos.usuario'])->find($id);
    }

    /**
     * Buscar ativo por número de série
     */
    public function findByNumeroSerie(string $numeroSerie): ?Ativo
    {
        return Ativo::where('numero_serie', $numeroSerie)->first();
    }

    /**
     * Listar todos com paginação
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Ativo::with('createdBy')->paginate($perPage);
    }

    /**
     * Buscar ativos com filtros (consulta avançada)
     */
    public function getWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Ativo::query();

        if (!empty($filters['categoria'])) {
            $query->where('categoria', $filters['categoria']);
        }

        if (!empty($filters['situacao'])) {
            $query->where('situacao', $filters['situacao']);
        }

        if (!empty($filters['localizacao'])) {
            $query->where('localizacao', 'like', "%{$filters['localizacao']}%");
        }

        if (!empty($filters['busca'])) {
            $busca = $filters['busca'];
            $query->where(function ($q) use ($busca) {
                $q->where('marca', 'like', "%{$busca}%")
                    ->orWhere('modelo', 'like', "%{$busca}%")
                    ->orWhere('numero_serie', 'like', "%{$busca}%");
            });
        }

        return $query->orderBy($filters['order_by'] ?? 'created_at', $filters['order_direction'] ?? 'desc')
            ->paginate($perPage);
    }

    /**
     * Obter ativos disponíveis para empréstimo
     */
    public function getDisponiveis(): Collection
    {
        return Ativo::where('situacao', 'disponivel')
            ->orderBy('marca')
            ->orderBy('modelo')
            ->get();
    }

    /**
     * Obter ativos emprestados
     */
    public function getEmprestados(): Collection
    {
        return Ativo::where('situacao', 'emprestado')
            ->with(['emprestimos' => function ($q) {
                $q->where('status', 'atribuido')->with('usuario');
            }])
            ->get();
    }

    /**
     * Obter ativos em manutenção
     */
    public function getEmManutencao(): Collection
    {
        return Ativo::where('situacao', 'manutencao')
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    /**
     * Obter ativos por categoria
     */
    public function getAtivosPorCategoria(string $categoria): Collection
    {
        return Ativo::where('categoria', $categoria)
            ->orderBy('marca')
            ->get();
    }

    /**
     * Obter ativos com garantia vencida
     */
    public function getAtivosGarantiaVencida(): Collection
    {
        return Ativo::whereNotNull('garantia_ate')
            ->where('garantia_ate', '<', now())
            ->orderBy('garantia_ate')
            ->get();
    }

    /**
     * Obter ativos em garantia
     */
    public function getAtivosEmGarantia(): Collection
    {
        return Ativo::whereNotNull('garantia_ate')
            ->where('garantia_ate', '>=', now())
            ->orderBy('garantia_ate')
            ->get();
    }

    /**
     * Criar novo ativo
     */
    public function create(array $data): Ativo
    {
        return Ativo::create($data);
    }

    /**
     * Atualizar ativo
     */
    public function update(Ativo $ativo, array $data): bool
    {
        return $ativo->update($data);
    }

    /**
     * Deletar ativo (soft delete)
     */
    public function delete(Ativo $ativo): bool
    {
        return $ativo->delete();
    }

    /**
     * Restaurar ativo (para retonar soft delete), OBS: só funciona com soft deletes
     */

    public function restore(Ativo $ativo): bool
    {
        return $ativo->restore();
    }

    /**
     * Contar total de ativos
     */
    public function count(): int
    {
        return Ativo::count();
    }

    /**
     * Contar ativos por situação
     */
    public function countBySituacao(string $situacao): int
    {
        return Ativo::where('situacao', $situacao)->count();
    }

    /**
     * Contar ativos por categoria
     */
    public function countByCategoria(string $categoria): int
    {
        return Ativo::where('categoria', $categoria)->count();
    }

    /**
     * Verificar se número de série existe
     */
    public function numeroSerieExiste(string $numeroSerie, ?int $ignoreId = null): bool
    {
        $query = Ativo::where('numero_serie', $numeroSerie);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    /**
     * Seleciona os Ativos apagados com softdelete e funcionados
     */

    public function findWithTrashed(int $id): ?Ativo
    {
        return Ativo::withTrashed()
            ->with(['createdBy', 'emprestimos.usuario'])
            ->find($id);
    }

    public function updateSituacao(Ativo $ativo, string $situacao): bool
    {
        return $ativo->update(['situacao' => $situacao]);
    }

    /**
     * Criar um novo empréstimo
     */
    public function createEmprestimo(array $data): Emprestimo
    {
        return Emprestimo::create($data);
    }

    /**
     * Buscar empréstimo ativo de um ativo
     */
    public function findEmprestimoAtivo(int $ativoId): ?Emprestimo
    {
        return Emprestimo::where('ativo_id', $ativoId)
            ->where('status', 'atribuido')
            ->whereNull('data_devolucao')
            ->first();
    }

    /**
     * Atualizar empréstimo
     */
    public function updateEmprestimo(Emprestimo $emprestimo, array $data): bool
    {
        return $emprestimo->update($data);
    }

    /**
     * Buscar empréstimos ativos de um usuário
     */
    public function getEmprestimosAtivosDoUsuario(int $usuarioId): Collection
    {
        return Emprestimo::where('usuario_id', $usuarioId)
            ->whereIn('status', ['atribuido', 'atrasado'])
            ->with('ativo')
            ->get();
    }

    /**
     * Buscar histórico de empréstimos de um ativo
     */
    public function getHistoricoEmprestimos(int $ativoId): Collection
    {
        return Emprestimo::where('ativo_id', $ativoId)
            ->with('usuario')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Buscar empréstimos atrasados
     */
    public function getEmprestimosAtrasados(): Collection
    {
        return Emprestimo::where('status', 'atribuido')
            ->whereNotNull('data_prevista_devolucao')
            ->where('data_prevista_devolucao', '<', now()->toDateString())
            ->get();
    }

    /**
     * Atualizar status do empréstimo para atrasado
     */
    public function marcarEmprestimoComoAtrasado(Emprestimo $emprestimo): bool
    {
        return $emprestimo->update(['status' => 'atrasado']);
    }
}
