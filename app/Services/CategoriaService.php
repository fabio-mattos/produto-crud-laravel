<?php

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoriaService
{
    public function listar(): LengthAwarePaginator
    {
        return Categoria::orderBy('nome')->paginate(15);
    }

    public function criar(array $dados): Categoria
    {
        return Categoria::create($dados);
    }

    public function atualizar(Categoria $categoria, array $dados): Categoria
    {
        $categoria->update($dados);

        return $categoria;
    }

    public function excluir(Categoria $categoria): void
    {
        $categoria->delete();
    }

    public function todasParaSelect(): \Illuminate\Database\Eloquent\Collection
    {
        return Categoria::orderBy('nome')->get(['id', 'nome']);
    }
}
