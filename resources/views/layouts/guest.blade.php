<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gestão Financeira') }}</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Estilos da aplicação -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Estilos específicos da tela de autenticação */
        .auth-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 50%, #1e3a5f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-brand {
            color: #1e3a5f;
            font-weight: 700;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper p-3">
        <div class="auth-card bg-white p-4 p-md-5">
            <!-- Logo / Marca -->
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                    <i class="bi bi-cash-coin text-primary fs-2"></i>
                </div>
                <h4 class="auth-brand">Gestão Financeira</h4>
                <p class="text-muted small">Sistema de controle financeiro pessoal</p>
            </div>

            {{ $slot }}
        </div>
    </div>
</body>
</html>
