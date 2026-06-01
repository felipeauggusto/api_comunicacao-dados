@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Editar Produto</h4>
        <p class="text-muted mb-0 small">{{ $produto->nome }}</p>
    </div>
</div>

<div class="card" style="max-width: 720px;">
    <div class="card-body p-4">
        <form action="{{ route('produtos.update', $produto) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('produtos._form')
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Salvar Alterações
                </button>
                <a href="{{ route('produtos.show', $produto) }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
