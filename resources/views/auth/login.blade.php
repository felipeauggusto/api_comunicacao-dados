<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistema de Vendas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; }
        .card-login { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.4); }
        .logo-circle { width: 72px; height: 72px; border-radius: 50%; background: #0d6efd; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
        .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 .2rem rgba(13,110,253,.2); }
        .btn-login { background: #0d6efd; border: none; font-weight: 600; padding: .7rem; }
        .btn-login:hover { background: #0b5ed7; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">
    <div class="container" style="max-width: 420px;">
        <div class="card card-login p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="logo-circle">
                    <i class="bi bi-cart3 text-white fs-2"></i>
                </div>
                <h4 class="fw-bold mb-0">Sistema de Vendas</h4>
                <p class="text-muted small">Faça login para continuar</p>
            </div>

            @if(session('erro'))
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    {{ session('erro') }}
                </div>
            @endif
            @if(session('sucesso'))
                <div class="alert alert-success d-flex align-items-center gap-2 py-2">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('sucesso') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">E-mail</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="seu@email.com"
                               autocomplete="email"
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="senha" class="form-label fw-semibold">Senha</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               id="senha"
                               name="senha"
                               class="form-control @error('senha') is-invalid @enderror"
                               placeholder="••••••••"
                               autocomplete="current-password">
                        <button class="btn btn-outline-secondary" type="button" id="toggleSenha" tabindex="-1">
                            <i class="bi bi-eye" id="iconeSenha"></i>
                        </button>
                        @error('senha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-login btn-primary w-100 text-white">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                <i class="bi bi-shield-lock me-1"></i>
                Conexão protegida com CSRF, rate limiting e sessão criptografada.
            </p>
        </div>
    </div>

    <script>
        document.getElementById('toggleSenha').addEventListener('click', function () {
            const campo = document.getElementById('senha');
            const icone = document.getElementById('iconeSenha');
            const visivel = campo.type === 'password';
            campo.type = visivel ? 'text' : 'password';
            icone.className = visivel ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
