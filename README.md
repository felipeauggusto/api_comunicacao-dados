# API Comunicação de Dados

Trabalho prático da disciplina de Desenvolvimento de API — Prof. Thiago Cavali.

API REST desenvolvida em **PHP + Laravel 11** com banco de dados **SQLite** (compatível com MySQL), autenticação por sessão e CRUD completo de produtos.

## Tecnologias

- PHP 8.4
- Laravel 11
- SQLite / MySQL
- Bootstrap 5
- Blade Templates

## Funcionalidades

- Login com autenticação por sessão
- Expiração de sessão com contador regressivo
- Redirecionamento automático para login em rotas protegidas
- CRUD completo de Produtos (criar, listar, editar, excluir)
- Dashboard com estatísticas

## Segurança

1. **Autenticação por sessão** com expiração configurável
2. **Proteção CSRF** em todos os formulários
3. **Rate limiting** no login (máximo 5 tentativas por minuto)
4. **Prevenção de session fixation** (`session()->regenerate()` no login)
5. **Proteção contra SQL Injection** via Eloquent ORM

## Como executar

```bash
# Instalar dependências
composer install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Criar banco e popular dados de exemplo
php artisan migrate:fresh --seed

# Subir servidor
php artisan serve
```

Acesse `http://localhost:8000` e faça login com:
- **E-mail:** `admin@vendas.com`
- **Senha:** `123456`

## Estrutura principal

```
app/Http/Controllers/
├── AuthController.php      # Login e logout
└── ProdutoController.php   # CRUD de produtos

app/Http/Middleware/
└── VerificarSessao.php     # Validação de sessão

resources/views/
├── auth/login.blade.php
├── dashboard.blade.php
└── produtos/               # index, create, edit, show
```
