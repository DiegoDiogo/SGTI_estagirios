<?php

namespace App\Repositories\Contracts;

use App\Models\Ativo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AtivoRepositoryInterface
{
    // Buscas básicas
    public function find(int $id): ?Ativo;
    public function findWithTrashed(int $id): ?Ativo;  // ← ADICIONAR
    public function findByNumeroSerie(string $numeroSerie): ?Ativo;

    // Listagens
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;
    public function getWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    // Filtros por situação
    public function getDisponiveis(): Collection;
    public function getEmprestados(): Collection;
    public function getEmManutencao(): Collection;

    // Filtros por categoria
    public function getAtivosPorCategoria(string $categoria): Collection;

    // Garantia
    public function getAtivosGarantiaVencida(): Collection;
    public function getAtivosEmGarantia(): Collection;

    // CRUD
    public function create(array $data): Ativo;
    public function update(Ativo $ativo, array $data): bool;
    public function delete(Ativo $ativo): bool;
    public function restore(Ativo $ativo): bool;  // ✅ Correto

    // Estatísticas
    public function count(): int;
    public function countBySituacao(string $situacao): int;
    public function countByCategoria(string $categoria): int;

    // Validações
    public function numeroSerieExiste(string $numeroSerie, ?int $ignoreId = null): bool;
}
