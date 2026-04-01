<x-guest-layout>
    <h5 class="fw-semibold mb-4 text-center text-muted">Criar nova conta</h5>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nome -->
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nome completo</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}"
                       placeholder="Seu nome" required autofocus autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- E-mail -->
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">E-mail</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}"
                       placeholder="seu@email.com" required autocomplete="username">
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
                       placeholder="Mínimo 8 caracteres" required autocomplete="new-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Confirmar Senha -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Confirmar senha</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" class="form-control"
                       id="password_confirmation" name="password_confirmation"
                       placeholder="Repita a senha" required autocomplete="new-password">
            </div>
        </div>

        <!-- Botão de Registro -->
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-person-plus me-2"></i>Criar conta
        </button>

        <!-- Link para login -->
        <div class="text-center mt-3">
            <span class="text-muted small">Já tem uma conta? </span>
            <a href="{{ route('login') }}" class="text-primary small fw-semibold text-decoration-none">
                Entrar
            </a>
        </div>
    </form>
</x-guest-layout>
