@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Informações do Perfil -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-person-circle me-2 text-primary"></i>Informações do Perfil
                    </h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nome</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">E-mail</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Salvar Alterações
                        </button>

                        @if (session('status') === 'profile-updated')
                            <span class="text-success ms-2 small">
                                <i class="bi bi-check-circle me-1"></i>Perfil atualizado com sucesso!
                            </span>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Alterar Senha -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield-lock me-2 text-warning"></i>Alterar Senha
                    </h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Senha Atual</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                   id="current_password" name="current_password" autocomplete="current-password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Nova Senha</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirmar Nova Senha</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-shield-check me-1"></i>Alterar Senha
                        </button>

                        @if (session('status') === 'password-updated')
                            <span class="text-success ms-2 small">
                                <i class="bi bi-check-circle me-1"></i>Senha alterada com sucesso!
                            </span>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Excluir Conta -->
            <div class="card shadow-sm border-danger border-opacity-25">
                <div class="card-header bg-white border-bottom border-danger border-opacity-25">
                    <h6 class="mb-0 fw-semibold text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Zona de Perigo
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Uma vez que sua conta for excluída, todos os dados serão permanentemente removidos.
                    </p>
                    <button type="button" class="btn btn-outline-danger btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalExcluirConta">
                        <i class="bi bi-trash me-1"></i>Excluir Conta
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmação para excluir conta -->
    <div class="modal fade" id="modalExcluirConta" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Excluir Conta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-body">
                        <p>Tem certeza que deseja excluir sua conta? Esta ação não pode ser desfeita.</p>
                        <div class="mb-3">
                            <label for="password_delete" class="form-label fw-semibold">Confirme sua senha</label>
                            <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                   id="password_delete" name="password" placeholder="Sua senha atual">
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Excluir Conta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
