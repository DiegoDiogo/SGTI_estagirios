<?php

namespace App\DTOs\Ativo;

use App\Http\Requests\Ativo\StoreAtivoRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AtivoDTO
{
    public function __construct(
        public readonly string $categoria,
        public readonly string $marca,
        public readonly string $modelo,
        public readonly string $numeroSerie,
        public readonly string $situacao = 'disponivel',
        public readonly ?string $localizacao = null,
        public readonly ?Carbon $dataAquisicao = null,
        public readonly ?Carbon $garantiaAte = null,
        public readonly ?string $observacoes = null,
        public readonly ?Carbon $createdBy = null,
    ) {}

    /**
     * Criar DTO a partir do FormRequest
     */

    public static function fromRequest(StoreAtivoRequest $request): self
    {
        return new self(
            categoria: $request->categoria,
            marca: $request->marca,
            modelo: $request->modelo,
            numeroSerie: $request->numero_serie,
            situacao: $request->situacao ?? 'disponivel',
            localizacao: $request->localizacao,
            dataAquisicao: $request->data_aquisicao ? Carbon::parse($request->data_aquisicao) : null,
            garantiaAte: $request->garantia_ate ? Carbon::parse($request->garantia_ate) : null,
            observacoes: $request->observacoes,
            createdBy: Auth::id(),
        );
    }

    /**
     * Criar DTO a partir de dados manualmente (para testes)
     */
    public static function fromArray(array $data): self
    {
        return new self(
            categoria: $data['categoria'],
            marca: $data['marca'],
            modelo: $data['modelo'],
            numeroSerie: $data['numero_serie'],
            situacao: $data['situacao'] ?? 'disponivel',
            localizacao: $data['localizacao'] ?? null,
            dataAquisicao: isset($data['data_aquisicao']) ? Carbon::parse($data['data_aquisicao']) : null,
            garantiaAte: isset($data['garantia_ate']) ? Carbon::parse($data['garantia_ate']) : null,
            observacoes: $data['observacoes'] ?? null,
            createdBy: $data['created_by'] ?? null,
        );
    }

    /**
     * Converter para array (para salvar no banco)
     */
    public function toArray(): array
    {
        return [
            'categoria' => $this->categoria,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'numero_serie' => $this->numeroSerie,
            'situacao' => $this->situacao,
            'localizacao' => $this->localizacao,
            'data_aquisicao' => $this->dataAquisicao?->format('Y-m-d'),
            'garantia_ate' => $this->garantiaAte?->format('Y-m-d'),
            'observacoes' => $this->observacoes,
            'created_by' => $this->createdBy,
        ];
    }

    /**
     * Verificar se o ativo está na garantia
     */
    public function estaNaGarantia(): bool
    {
        if (!$this->garantiaAte) {
            return false;
        }

        return Carbon::now()->lessThanOrEqualTo($this->garantiaAte);
    }

    /**
     * Verificar se a data de aquisição é válida
     */
    public function isDataAquisicaoValida(): bool
    {
        if (!$this->dataAquisicao) {
            return true; // É opcional
        }

        return $this->dataAquisicao->lessThanOrEqualTo(Carbon::now());
    }

    /**
     * Obter idade do ativo em dias (se tiver data de aquisição)
     */
    public function getIdadeEmDias(): ?int
    {
        if (!$this->dataAquisicao) {
            return null;
        }

        return $this->dataAquisicao->diffInDays(Carbon::now());
    }
}
