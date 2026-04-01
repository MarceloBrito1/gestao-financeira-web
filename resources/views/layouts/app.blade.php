<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gestão Financeira') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Estilos da aplicação (Bootstrap + customizações) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar de Navegação -->
        <nav class="sidebar d-flex flex-column">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <i class="bi bi-cash-coin me-2"></i> Gestão Financeira
            </a>

            <ul class="nav flex-column mt-3 flex-grow-1">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('transacoes.index') }}"
                       class="nav-link {{ request()->routeIs('transacoes.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i> Transações
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('categorias.index') }}"
                       class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Categorias
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('uploads.index') }}"
                       class="nav-link {{ request()->routeIs('uploads.*') ? 'active' : '' }}">
                        <i class="bi bi-cloud-upload"></i> Uploads
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('relatorios.index') }}"
                       class="nav-link {{ request()->routeIs('relatorios.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i> Relatórios
                    </a>
                </li>
            </ul>

            <!-- Usuário no rodapé da sidebar -->
            <div class="p-3 border-top border-white border-opacity-10 mt-auto">
                <div class="d-flex align-items-center text-white-50 mb-2">
                    <i class="bi bi-person-circle me-2 fs-5"></i>
                    <span class="small text-truncate">{{ Auth::user()->name }}</span>
                </div>
                <a href="{{ route('profile.edit') }}" class="nav-link py-1">
                    <i class="bi bi-gear"></i> Perfil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </button>
                </form>
            </div>
        </nav>

        <!-- Conteúdo Principal -->
        <main class="main-content flex-grow-1">
            <!-- Navbar Superior -->
            <div class="top-navbar d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark fw-semibold">@yield('title', 'Dashboard')</h5>
                <div class="text-muted small">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ now()->format('d/m/Y') }}
                </div>
            </div>

            <!-- Alertas de Sessão -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Conteúdo da Página -->
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
