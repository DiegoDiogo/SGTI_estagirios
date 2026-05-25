<?php

namespace App\Repositories\Contracts;

use App\Models\Emprestimo;
use Illuminate\Support\Collection;

interface EmprestimoRepositoryInterface
{
    /**
     * Buscar empréstimo por ID
     */
    public function find(int $id): ?Emprestimo;
    
    /**
     * Buscar empréstimo com ativo e usuário
     */
    public function findWithAtivo(int $id): ?Emprestimo;
    
    /**
     * Criar empréstimo
     */
    public function create(array $data): Emprestimo;
    
    /**
     * Atualizar empréstimo
     */
    public function update(Emprestimo $emprestimo, array $data): bool;
    
    /**
     * Deletar empréstimo
     */
    public function delete(Emprestimo $emprestimo): bool;
    
    /**
     * Buscar empréstimo ativo de um ativo
     */
    public function findEmprestimoAtivo(int $ativoId): ?Emprestimo;
    
    /**
     * Buscar empréstimos ativos de um usuário
     */
    public function getEmprestimosAtivosDoUsuario(int $usuarioId): Collection;
    
    /**
     * Buscar histórico de empréstimos de um ativo
     */
    public function getHistoricoEmprestimos(int $ativoId): Collection;
    
    /**
     * Buscar empréstimos atrasados
     */
    public function getEmprestimosAtrasados(): Collection;
    
    /**
     * Marcar empréstimo como atrasado
     */
    public function marcarEmprestimoComoAtrasado(Emprestimo $emprestimo): bool;
    
    /**
     * Listar todos os empréstimos com filtros
     */
    public function getAllWithFilters(array $filters, int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator;
}