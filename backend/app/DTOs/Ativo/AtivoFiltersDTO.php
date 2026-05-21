<?php

namespace App\DTOs\Ativo;

use Illuminate\Http\Request;

class AtivoFiltersDTO
{
    public function __construct(
        public readonly ?string $categoria = null,
        public readonly ?string $situacao = null,
        public readonly ?string $busca = null,
        public readonly ?string $localizacao = null,
        public readonly int $perPage = 15,
        public readonly string $orderBy = 'created_at',
        public readonly string $orderDirection = 'desc',
    ) {}

    /**
     * Criar DTO a partir da Request
     */
    public static function fromRequest(Request $request): self
    {
        return new self(
            categoria: $request->query('categoria'),
            situacao: $request->query('situacao'),
            busca: $request->query('busca'),
            localizacao: $request->query('localizacao'),
            perPage: (int) $request->query('per_page', 15),
            orderBy: $request->query('order_by', 'created_at'),
            orderDirection: $request->query('order_direction', 'desc'),
        );
    }

    /**
     * Verificar se tem filtros ativos
     */
    public function hasFilters(): bool
    {
        return $this->categoria !== null
            || $this->situacao !== null
            || $this->busca !== null
            || $this->localizacao !== null;
    }

    /**
     * Obter array com todos os parâmetros para manter na paginação
     */
    public function getQueryParams(): array
    {
        return array_filter([
            'categoria' => $this->categoria,
            'situacao' => $this->situacao,
            'busca' => $this->busca,
            'localizacao' => $this->localizacao,
            'per_page' => $this->perPage,
            'order_by' => $this->orderBy,
            'order_direction' => $this->orderDirection,
        ], fn($value) => $value !== null);
    }
}
