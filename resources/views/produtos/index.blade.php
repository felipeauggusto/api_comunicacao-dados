@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Produtos</h4>
        <p class="text-muted mb-0">Gerenciamento de produtos</p>
    </div>
    <a href="{{ route('produtos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Novo Produto
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('produtos.index') }}" class="d-flex gap-2">
            <input type="search"
                   name="busca"
                   class="form-control"
                   placeholder="Buscar por nome ou categoria..."
                   value="{{ $busca }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-search"></i>
            </button>
            @if($busca)
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-danger">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produtos as $produto)
                        <tr>
                            <td class="text-muted small">{{ $produto->id }}</td>
                            <td class="fw-semibold">{{ $produto->nome }}</td>
                            <td>{{ $produto->categoria ?? '—' }}</td>
                            <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td>
                                @if($produto->estoque === 0)
                                    <span class="text-danger fw-semibold">0</span>
                                @else
                                    {{ $produto->estoque }}
                                @endif
                            </td>
                            <td>
                                @if($produto->ativo)
                                    <span class="badge bg-success">Ativo</span>
                                @else
                                    <span class="badge bg-secondary">Inativo</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('produtos.show', $produto) }}"
                                   class="btn btn-sm btn-outline-info me-1"
                                   title="Visualizar">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('produtos.edit', $produto) }}"
                                   class="btn btn-sm btn-outline-primary me-1"
                                   title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('produtos.destroy', $produto) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Confirma a exclusão de \'{{ addslashes($produto->nome) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                @if($busca)
                                    Nenhum produto encontrado para <strong>{{ $busca }}</strong>.
                                @else
                                    Nenhum produto cadastrado.
                                    <a href="{{ route('produtos.create') }}">Cadastrar o primeiro</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($produtos->hasPages())
        <div class="card-footer">
            {{ $produtos->links() }}
        </div>
    @endif
</div>
@endsection
