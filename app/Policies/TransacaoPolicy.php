<?php

namespace App\Policies;

use App\Models\Transacao;
use App\Models\User;

/**
 * Policy de Transação
 * Define as regras de autorização para operações em transações.
 */
class TransacaoPolicy
{
    /**
     * Verifica se o usuário pode visualizar a transação.
     */
    public function view(User $user, Transacao $transacao): bool
    {
        return $user->id === $transacao->user_id;
    }

    /**
     * Verifica se o usuário pode atualizar a transação.
     */
    public function update(User $user, Transacao $transacao): bool
    {
        return $user->id === $transacao->user_id;
    }

    /**
     * Verifica se o usuário pode excluir a transação.
     */
    public function delete(User $user, Transacao $transacao): bool
    {
        return $user->id === $transacao->user_id;
    }
}
