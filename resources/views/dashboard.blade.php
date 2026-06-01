@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <p class="text-muted mb-0">Bem-vindo, {{ session('usuario_nome') }}!</p>
    </div>
    <span class="badge bg-success fs-6">
        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> Online
    </span>
</div>

@php
    $totalProdutos    = \App\Models\Produto::count();
    $produtosAtivos   = \App\Models\Produto::where('ativo', true)->count();
    $semEstoque       = \App\Models\Produto::where('estoque', 0)->count();
    $valorTotal       = \App\Models\Produto::where('ativo', true)->sum(\Illuminate\Support\Facades\DB::raw('preco * estoque'));
@endphp

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                    <i class="bi bi-box-seam fs-3 text-primary"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $totalProdutos }}</div>
                    <div class="text-muted small">Total de Produtos</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-success bg-opacity-10">
                    <i class="bi bi-check-circle fs-3 text-success"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $produtosAtivos }}</div>
                    <div class="text-muted small">Produtos Ativos</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-danger bg-opacity-10">
                    <i class="bi bi-exclamation-triangle fs-3 text-danger"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $semEstoque }}</div>
                    <div class="text-muted small">Sem Estoque</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                    <i class="bi bi-currency-dollar fs-3 text-warning"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">R$ {{ number_format($valorTotal, 2, ',', '.') }}</div>
                    <div class="text-muted small">Valor em Estoque</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Últimos Produtos Cadastrados</span>
        <a href="{{ route('produtos.index') }}" class="btn btn-sm btn-primary">Ver todos</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Produto::latest()->take(5)->get() as $produto)
                        <tr>
                            <td>{{ $produto->nome }}</td>
                            <td>{{ $produto->categoria ?? '—' }}</td>
                            <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td>{{ $produto->estoque }}</td>
                            <td>
                                @if($produto->ativo)
                                    <span class="badge bg-success">Ativo</span>
                                @else
                                    <span class="badge bg-secondary">Inativo</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Nenhum produto cadastrado ainda.
                                <a href="{{ route('produtos.create') }}">Cadastrar agora</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
