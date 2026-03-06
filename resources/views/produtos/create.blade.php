@extends('layouts.app')

@section('title', 'Novo Produto')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><i class="bi bi-plus-square"></i> Novo Produto</h4>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('produtos.store') }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="codigo" class="form-label">Código <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="codigo"
                                    name="codigo"
                                    class="form-control @error('codigo') is-invalid @enderror"
                                    value="{{ old('codigo') }}"
                                    maxlength="50"
                                    required
                                    autofocus
                                >
                                @error('codigo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <label for="nome" class="form-label">Nome <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    class="form-control @error('nome') is-invalid @enderror"
                                    value="{{ old('nome') }}"
                                    maxlength="200"
                                    required
                                >
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="valor" class="form-label">Valor (R$) <span class="text-danger">*</span></label>
                                <input
                                    type="number"
                                    id="valor"
                                    name="valor"
                                    class="form-control @error('valor') is-invalid @enderror"
                                    value="{{ old('valor') }}"
                                    min="0"
                                    step="0.01"
                                    required
                                >
                                @error('valor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <label for="categoria_id" class="form-label">
                                    Categoria <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <select
                                        id="categoria_id"
                                        name="categoria_id"
                                        class="form-select @error('categoria_id') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">Selecione...</option>
                                        @foreach($categorias as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ (old('categoria_id', $categoriaSelecionadaId) == $cat->id) ? 'selected' : '' }}>
                                                {{ $cat->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="button"
                                            class="btn btn-outline-primary"
                                            title="Nova categoria"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalNovaCategoria">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                    @error('categoria_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">
                                    Categoria não listada?
                                    <button type="button" class="btn btn-link btn-sm p-0"
                                            data-bs-toggle="modal" data-bs-target="#modalNovaCategoria">
                                        Cadastre aqui
                                    </button>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Salvar Produto
                            </button>
                            <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Nova Categoria --}}
    <div class="modal fade" id="modalNovaCategoria" tabindex="-1" aria-labelledby="modalNovaCategoriaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalNovaCategoriaLabel">
                        <i class="bi bi-tag"></i> Nova Categoria
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="modalCategoriaErro" class="alert alert-danger d-none"></div>
                    <label for="nomeCategoria" class="form-label">
                        Nome da categoria <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="nomeCategoria"
                        class="form-control"
                        maxlength="100"
                        placeholder="Ex: Eletrônicos"
                    >
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="button" id="btnSalvarCategoria" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Criar e Selecionar
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('btnSalvarCategoria').addEventListener('click', function () {
    const input = document.getElementById('nomeCategoria');
    const erroBox = document.getElementById('modalCategoriaErro');
    const nome = input.value.trim();

    erroBox.classList.add('d-none');
    erroBox.textContent = '';

    if (!nome) {
        erroBox.textContent = 'O nome da categoria é obrigatório.';
        erroBox.classList.remove('d-none');
        input.focus();
        return;
    }

    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Salvando...';

    fetch('{{ route('categorias.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ nome }),
    })
    .then(async function (res) {
        if (res.status === 201) {
            return res.json();
        }
        if (res.status === 422) {
            const data = await res.json();
            const msgs = Object.values(data.errors).flat();
            throw new Error(msgs.join(' '));
        }
        throw new Error('Erro ao criar categoria. Tente novamente.');
    })
    .then(function (categoria) {
        const select = document.getElementById('categoria_id');
        const option = new Option(categoria.nome, categoria.id, true, true);
        select.appendChild(option);
        select.value = categoria.id;

        input.value = '';
        bootstrap.Modal.getInstance(document.getElementById('modalNovaCategoria')).hide();
    })
    .catch(function (err) {
        erroBox.textContent = err.message;
        erroBox.classList.remove('d-none');
    })
    .finally(function () {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Criar e Selecionar';
    });
});

// Limpa o modal ao fechar
document.getElementById('modalNovaCategoria').addEventListener('hidden.bs.modal', function () {
    document.getElementById('nomeCategoria').value = '';
    document.getElementById('modalCategoriaErro').classList.add('d-none');
});
</script>
@endpush
