<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use App\Services\CategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function __construct(private readonly CategoriaService $service) {}

    public function index(): View
    {
        $categorias = $this->service->listar();

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(StoreCategoriaRequest $request): JsonResponse|RedirectResponse
    {
        $categoria = $this->service->criar($request->validated());

        // Chamada via AJAX (modal de produto): retorna JSON sem redirecionar
        if ($request->expectsJson()) {
            return response()->json([
                'id'   => $categoria->id,
                'nome' => $categoria->nome,
            ], 201);
        }

        return redirect()->route('categorias.index')
            ->with('success', "Categoria \"{$categoria->nome}\" cadastrada com sucesso.");
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $this->service->atualizar($categoria, $request->validated());

        return redirect()->route('categorias.index')
            ->with('success', "Categoria atualizada com sucesso.");
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->produtos()->exists()) {
            return back()->with('error', 'Não é possível excluir uma categoria com produtos vinculados.');
        }

        $this->service->excluir($categoria);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria excluída com sucesso.');
    }
}
