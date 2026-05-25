<?php

namespace App\DTOs\Ativo;

use Illuminate\Http\Request;

class AtivoFiltersDTO
{
    public function __construct() {}

    /**
     * Criar DTO a partir da Request
     */
    public static function fromRequest(Request $request): self
    {
        return new self();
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
        return array_filter([]);
    }
}
