@extends('layouts.app')

@section('title', $produto->nome)

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Detalhes do Produto</h4>
        <p class="text-muted mb-0 small">Visualização completa</p>
    </div>
</div>

<div class="card" style="max-width: 720px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ $produto->nome }}</span>
        @if($produto->ativo)
            <span class="badge bg-success">Ativo</span>
        @else
            <span class="badge bg-secondary">Inativo</span>
        @endif
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4 text-muted">ID</dt>
            <dd class="col-sm-8">{{ $produto->id }}</dd>

            <dt class="col-sm-4 text-muted">Nome</dt>
            <dd class="col-sm-8">{{ $produto->nome }}</dd>

            <dt class="col-sm-4 text-muted">Descrição</dt>
            <dd class="col-sm-8">{{ $produto->descricao ?: '—' }}</dd>

            <dt class="col-sm-4 text-muted">Preço</dt>
            <dd class="col-sm-8 fw-semibold text-success">
                R$ {{ number_format($produto->preco, 2, ',', '.') }}
            </dd>

            <dt class="col-sm-4 text-muted">Estoque</dt>
            <dd class="col-sm-8 {{ $produto->estoque === 0 ? 'text-danger fw-semibold' : '' }}">
                {{ $produto->estoque }} unidades
            </dd>

            <dt class="col-sm-4 text-muted">Categoria</dt>
            <dd class="col-sm-8">{{ $produto->categoria ?: '—' }}</dd>

            <dt class="col-sm-4 text-muted">Cadastrado em</dt>
            <dd class="col-sm-8">{{ $produto->created_at->format('d/m/Y H:i') }}</dd>

            <dt class="col-sm-4 text-muted">Última atualização</dt>
            <dd class="col-sm-8">{{ $produto->updated_at->format('d/m/Y H:i') }}</dd>
        </dl>
    </div>
    <div class="card-footer d-flex gap-2">
        <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <form action="{{ route('produtos.destroy', $produto) }}"
              method="POST"
              onsubmit="return confirm('Confirma a exclusão de \'{{ addslashes($produto->nome) }}\'?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>Excluir
            </button>
        </form>
    </div>
</div>
@endsection
