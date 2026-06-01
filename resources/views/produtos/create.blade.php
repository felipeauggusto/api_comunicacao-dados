@extends('layouts.app')

@section('title', 'Novo Produto')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Novo Produto</h4>
        <p class="text-muted mb-0 small">Preencha os dados do produto</p>
    </div>
</div>

<div class="card" style="max-width: 720px;">
    <div class="card-body p-4">
        <form action="{{ route('produtos.store') }}" method="POST" novalidate>
            @csrf
            @include('produtos._form')
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Salvar Produto
                </button>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
