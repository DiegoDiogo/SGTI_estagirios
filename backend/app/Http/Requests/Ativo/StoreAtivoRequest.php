<?php

namespace App\Http\Requests\Ativo;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAtivoRequest extends FormRequest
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

        //Nega acesso a usuarios solicitantes
        return in_array($user->perfil, ['admin', 'tecnico', 'estagiario']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'categoria' => 'required|in:hardware,software,periferico,rede',
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:100',
            'numero_serie' => 'required|string|max:50|unique:ativos',
            'situacao' => 'nullable|in:disponivel,emprestado,manutencao,descartado',
            'localizacao' => 'nullable|string|max:100',
            'data_aquisicao' => 'nullable|date|before_or_equal:today',
            'garantia_ate' => 'nullable|date|after_or_equal:data_aquisicao',
        ];
    }

    public function messages()
    {
        return [
            'categoria.required' => 'A categoria do ativo é obrigatória.',
            'categoria.in' => 'Categoria inválida. Use: hardware, software, periferico ou rede.',
            'marca.required' => 'A marca do ativo é obrigatória.',
            'marca.max' => 'A marca não pode ter mais de 50 caracteres.',
            'modelo.required' => 'O modelo do ativo é obrigatório.',
            'modelo.max' => 'O modelo não pode ter mais de 100 caracteres.',
            'numero_serie.required' => 'O número de série é obrigatório.',
            'numero_serie.unique' => 'Este número de série já está cadastrado.',
            'numero_serie.max' => 'O número de série não pode ter mais de 50 caracteres.',
            'situacao.in' => 'Situação inválida. Use: disponivel, emprestado, manutencao ou descartado.',
            'localizacao.max' => 'A localização não pode ter mais de 100 caracteres.',
            'data_aquisicao.date' => 'Data de aquisição inválida.',
            'data_aquisicao.before_or_equal' => 'A data de aquisição não pode ser no futuro.',
            'garantia_ate.date' => 'Data de garantia inválida.',
            'garantia_ate.after_or_equal' => 'A data de garantia deve ser igual ou posterior à data de aquisição.',
        ];
    }
}
