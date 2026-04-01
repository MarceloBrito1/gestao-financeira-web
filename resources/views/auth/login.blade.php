<x-guest-layout>
    <!-- Alertas de sessão -->
    @if (session('status'))
        <div class="alert alert-success mb-3">{{ session('status') }}</div>
    @endif

    <h5 class="fw-semibold mb-4 text-center text-muted">Faça seu login</h5>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- E-mail -->
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">E-mail</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}"
                       placeholder="seu@email.com" required autofocus autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Senha -->
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Senha</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password"
                       placeholder="••••••••" required autocomplete="current-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Lembrar-me -->
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted small" for="remember">Lembrar-me</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-primary small text-decoration-none">
                    Esqueceu a senha?
                </a>
            @endif
        </div>

        <!-- Botão de Login -->
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
        </button>

        <!-- Link para registro -->
        @if (Route::has('register'))
            <div class="text-center mt-3">
                <span class="text-muted small">Ainda não tem conta? </span>
                <a href="{{ route('register') }}" class="text-primary small fw-semibold text-decoration-none">
                    Criar conta
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>
