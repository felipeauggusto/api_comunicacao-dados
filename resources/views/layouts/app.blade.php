<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema de Vendas')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .sidebar { min-height: calc(100vh - 56px); background: #212529; }
        .sidebar .nav-link { color: #adb5bd; border-radius: 6px; margin-bottom: 2px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #0d6efd; color: #fff; }
        .sidebar .nav-link i { width: 20px; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .sessao-info { font-size: .8rem; color: #adb5bd; }
        .badge-ativo { background: #198754; }
        .badge-inativo { background: #6c757d; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-cart3 me-2"></i>Sistema de Vendas
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="sessao-info">
                <i class="bi bi-person-circle me-1"></i>{{ session('usuario_nome') }}
                &nbsp;|&nbsp;
                <i class="bi bi-clock me-1"></i>Sessão expira em
                <span id="contador-sessao" class="fw-bold text-warning">30:00</span>
            </span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-right me-1"></i>Sair
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-md-block sidebar py-3 px-2">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('produtos.*') ? 'active' : '' }}"
                       href="{{ route('produtos.index') }}">
                        <i class="bi bi-box-seam"></i> Produtos
                    </a>
                </li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto py-4 px-4">
            @if(session('sucesso'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('sucesso') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('erro'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('erro') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Contador regressivo de expiração de sessão
    (function () {
        const minutos = {{ config('session.lifetime') }};
        let segundosTotais = minutos * 60;

        const el = document.getElementById('contador-sessao');
        if (!el) return;

        const intervalo = setInterval(() => {
            segundosTotais--;
            if (segundosTotais <= 0) {
                clearInterval(intervalo);
                alert('Sua sessão expirou. Você será redirecionado para o login.');
                window.location.href = '{{ route("login") }}';
                return;
            }
            const m = String(Math.floor(segundosTotais / 60)).padStart(2, '0');
            const s = String(segundosTotais % 60).padStart(2, '0');
            el.textContent = `${m}:${s}`;

            if (segundosTotais <= 60) {
                el.classList.add('text-danger');
                el.classList.remove('text-warning');
            }
        }, 1000);

        // Reseta o contador ao detectar atividade do usuário
        let debounce;
        document.addEventListener('click', () => {
            clearTimeout(debounce);
            debounce = setTimeout(() => {
                segundosTotais = minutos * 60;
                el.classList.remove('text-danger');
                el.classList.add('text-warning');
            }, 500);
        });
    })();
</script>
</body>
</html>
