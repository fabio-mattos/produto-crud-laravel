@extends('layouts.app')

@section('title', 'Editar Categoria')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Categoria</h4>
                <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('categorias.update', $categoria) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="nome"
                                name="nome"
                                class="form-control @error('nome') is-invalid @enderror"
                                value="{{ old('nome', $categoria->nome) }}"
                                maxlength="100"
                                required
                                autofocus
                            >
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Atualizar
                            </button>
                            <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
