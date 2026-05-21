<?php

namespace App\Http\Requests\Ativo;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAtivoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        
        // Se não está logado, nega acesso
        if (!$user) {
            return false;
        }
        
        // Admin e técnico podem editar ativos
        return in_array($user->perfil, ['admin', 'tecnico']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Pega o ID do ativo da URL (ex: /api/ativos/5)
        $ativoId = $this->route('ativo');
        
        return [
            'categoria' => ['sometimes', Rule::in(['hardware', 'software', 'periferico', 'rede'])],
            'marca' => 'sometimes|string|max:50',
            'modelo' => 'sometimes|string|max:100',
            'numero_serie' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('ativos', 'numero_serie')->ignore($ativoId)
            ],
            'situacao' => ['sometimes', Rule::in(['disponivel', 'emprestado', 'manutencao', 'descartado'])],
            'localizacao' => 'nullable|string|max:100',
            'data_aquisicao' => 'nullable|date|before_or_equal:today',
            'garantia_ate' => 'nullable|date|after_or_equal:data_aquisicao',
            'observacoes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'categoria.in' => 'Categoria inválida. Use: hardware, software, periferico ou rede.',
            'marca.max' => 'A marca não pode ter mais de 50 caracteres.',
            'modelo.max' => 'O modelo não pode ter mais de 100 caracteres.',
            'numero_serie.max' => 'O número de série não pode ter mais de 50 caracteres.',
            'numero_serie.unique' => 'Este número de série já está sendo usado por outro ativo.',
            'situacao.in' => 'Situação inválida. Use: disponivel, emprestado, manutencao ou descartado.',
            'localizacao.max' => 'A localização não pode ter mais de 100 caracteres.',
            'data_aquisicao.date' => 'Data de aquisição inválida.',
            'data_aquisicao.before_or_equal' => 'A data de aquisição não pode ser no futuro.',
            'garantia_ate.date' => 'Data de garantia inválida.',
            'garantia_ate.after_or_equal' => 'A data de garantia deve ser igual ou posterior à data de aquisição.',
            'observacoes.max' => 'As observações não podem ter mais de 500 caracteres.',
        ];
    }
}