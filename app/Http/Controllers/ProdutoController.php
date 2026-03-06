<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Produto;
use App\Services\CategoriaService;
use App\Services\ProdutoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    public function __construct(
        private readonly ProdutoService $produtoService,
        private readonly CategoriaService $categoriaService,
    ) {}

    public function index(): View
    {
        $produtos = $this->produtoService->listar();

        return view('produtos.index', compact('produtos'));
    }

    public function create(): View
    {
        $categorias = $this->categoriaService->todasParaSelect();
        $categoriaSelecionadaId = session()->pull('categoria_selecionada_id');

        return view('produtos.create', compact('categorias', 'categoriaSelecionadaId'));
    }

    public function store(StoreProdutoRequest $request): RedirectResponse
    {
        $produto = $this->produtoService->criar($request->validated());

        return redirect()->route('produtos.index')
            ->with('success', "Produto \"{$produto->nome}\" cadastrado com sucesso.");
    }

    public function edit(Produto $produto): View
    {
        $categorias = $this->categoriaService->todasParaSelect();

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    public function update(UpdateProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $this->produtoService->atualizar($produto, $request->validated());

        return redirect()->route('produtos.index')
            ->with('success', "Produto atualizado com sucesso.");
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        $this->produtoService->excluir($produto);

        return redirect()->route('produtos.index')
            ->with('success', 'Produto excluído com sucesso.');
    }
}
