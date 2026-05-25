<?php

namespace App\Repositories;

use App\Models\Emprestimo;
use App\Repositories\Contracts\EmprestimoRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EmprestimoRepository implements EmprestimoRepositoryInterface
{
    /**
     * Buscar empréstimo por ID
     */
    public function find(int $id): ?Emprestimo
    {
        return Emprestimo::find($id);
    }

    /**
     * Buscar empréstimo com ativo e usuário
     */
    public function findWithAtivo(int $id): ?Emprestimo
    {
        return Emprestimo::with(['ativo', 'usuario', 'registradoPor'])
            ->find($id);
    }

    /**
     * Criar empréstimo
     */
    public function create(array $data): Emprestimo
    {
        return Emprestimo::create($data);
    }

    /**
     * Atualizar empréstimo
     */
    public function update(Emprestimo $emprestimo, array $data): bool
    {
        return $emprestimo->update($data);
    }

    /**
     * Deletar empréstimo
     */
    public function delete(Emprestimo $emprestimo): bool
    {
        return $emprestimo->delete();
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
     * Marcar empréstimo como atrasado
     */
    public function marcarEmprestimoComoAtrasado(Emprestimo $emprestimo): bool
    {
        return $emprestimo->update(['status' => 'atrasado']);
    }

    /**
     * Listar todos os empréstimos com filtros
     */
    public function getAllWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Emprestimo::with(['ativo', 'usuario', 'registradoPor']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['tipo'])) {
            $query->where('tipo_movimentacao', $filters['tipo']);
        }

        if (!empty($filters['usuario_id'])) {
            $query->where('usuario_id', $filters['usuario_id']);
        }

        if (!empty($filters['data_inicio'])) {
            $query->whereDate('data_atribuicao', '>=', $filters['data_inicio']);
        }

        if (!empty($filters['data_fim'])) {
            $query->whereDate('data_atribuicao', '<=', $filters['data_fim']);
        }

        return $query->orderBy($filters['order_by'] ?? 'created_at', $filters['order_direction'] ?? 'desc')
            ->paginate($perPage);
    }
}
