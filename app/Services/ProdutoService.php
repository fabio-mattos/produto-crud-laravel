<?php

namespace App\Services;

use App\Models\Produto;
use Illuminate\Pagination\LengthAwarePaginator;

class ProdutoService
{
    public function listar(): LengthAwarePaginator
    {
        return Produto::with('categoria')
            ->orderBy('nome')
            ->paginate(15);
    }

    public function criar(array $dados): Produto
    {
        return Produto::create($dados);
    }

    public function atualizar(Produto $produto, array $dados): Produto
    {
        $produto->update($dados);

        return $produto;
    }

    public function excluir(Produto $produto): void
    {
        $produto->delete();
    }
}
