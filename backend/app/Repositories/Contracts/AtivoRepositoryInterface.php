<?php

namespace App\Repositories\Contracts;

use App\Models\Ativo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AtivoRepositoryInterface
{
    public function find(int $id): ?Ativo;
    public function findByNumeroSerie(string $numeroSerie): ?Ativo;
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;
    public function getWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;
    public function getDisponiveis(): Collection;
    public function getEmprestados(): Collection;
    public function getEmManutencao(): Collection;
    public function getAtivosPorCategoria(string $categoria): Collection;
    public function getAtivosGarantiaVencida(): Collection;
    public function getAtivosEmGarantia(): Collection;
    public function create(array $data): Ativo;
    public function update(Ativo $ativo, array $data): bool;
    public function delete(Ativo $ativo): bool;
    public function restore(Ativo $ativo): bool;
    public function count(): int;
    public function countBySituacao(string $situacao): int;
    public function countByCategoria(string $categoria): int;
    public function numeroSerieExiste(string $numeroSerie, ?int $ignoreId = null): bool;
    public function findWithTrashed(int $id): ?Ativo;
    public function updateSituacao(Ativo $ativo, string $situacao): bool;
}