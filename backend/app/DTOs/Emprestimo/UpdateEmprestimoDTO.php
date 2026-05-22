<?php

namespace App\DTOs\Ativo;

use App\Http\Requests\Ativo\UpdateAtivoRequest;
use Carbon\Carbon;

class UpdateAtivoDTO
{
    public function __construct(
        public readonly ?string $categoria = null,
        public readonly ?string $marca = null,
        public readonly ?string $modelo = null,
        public readonly ?string $numeroSerie = null,
        public readonly ?string $situacao = null,
        public readonly ?string $localizacao = null,
        public readonly ?Carbon $dataAquisicao = null,
        public readonly ?Carbon $garantiaAte = null,
        public readonly ?string $observacoes = null,
    ) {}

    /**
     * Criar DTO a partir do FormRequest
     */
    public static function fromRequest(UpdateAtivoRequest $request): self
    {
        return new self(
            categoria: $request->categoria,
            marca: $request->marca,
            modelo: $request->modelo,
            numeroSerie: $request->numero_serie,
            situacao: $request->situacao,
            localizacao: $request->localizacao,
            dataAquisicao: $request->data_aquisicao ? Carbon::parse($request->data_aquisicao) : null,
            garantiaAte: $request->garantia_ate ? Carbon::parse($request->garantia_ate) : null,
            observacoes: $request->observacoes,
        );
    }

    /**
     * Criar DTO a partir de dados manualmente (para testes)
     */
    public static function fromArray(array $data): self
    {
        return new self(
            categoria: $data['categoria'] ?? null,
            marca: $data['marca'] ?? null,
            modelo: $data['modelo'] ?? null,
            numeroSerie: $data['numero_serie'] ?? null,
            situacao: $data['situacao'] ?? null,
            localizacao: $data['localizacao'] ?? null,
            dataAquisicao: isset($data['data_aquisicao']) ? Carbon::parse($data['data_aquisicao']) : null,
            garantiaAte: isset($data['garantia_ate']) ? Carbon::parse($data['garantia_ate']) : null,
            observacoes: $data['observacoes'] ?? null,
        );
    }

    /**
     * Converter para array (remove campos null)
     */
    public function toArray(): array
    {
        return array_filter([
            'categoria' => $this->categoria,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'numero_serie' => $this->numeroSerie,
            'situacao' => $this->situacao,
            'localizacao' => $this->localizacao,
            'data_aquisicao' => $this->dataAquisicao?->format('Y-m-d'),
            'garantia_ate' => $this->garantiaAte?->format('Y-m-d'),
            'observacoes' => $this->observacoes,
        ], fn($value) => $value !== null);
    }

    /**
     * Verificar se há algum campo para atualizar
     */
    public function hasChanges(): bool
    {
        return !empty($this->toArray());
    }

    /**
     * Verificar se está tentando atualizar o número de série
     */
    public function isUpdatingNumeroSerie(): bool
    {
        return $this->numeroSerie !== null;
    }
}