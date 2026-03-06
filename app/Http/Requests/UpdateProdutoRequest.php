<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('produtos', 'codigo')->ignore($this->route('produto')),
            ],
            'nome'         => ['required', 'string', 'max:200'],
            'valor'        => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required'       => 'O código do produto é obrigatório.',
            'codigo.unique'         => 'Já existe um produto com este código.',
            'nome.required'         => 'O nome do produto é obrigatório.',
            'valor.required'        => 'O valor é obrigatório.',
            'valor.numeric'         => 'O valor deve ser um número.',
            'valor.min'             => 'O valor não pode ser negativo.',
            'categoria_id.required' => 'Selecione uma categoria.',
            'categoria_id.exists'   => 'Categoria inválida.',
        ];
    }
}
