<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model de Transação Financeira
 * Representa um lançamento financeiro (receita ou despesa).
 */
class Transacao extends Model
{
    use HasFactory;

    protected $table = 'transacoes';

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'user_id',
        'descricao',
        'valor',
        'tipo',
        'categoria_id',
        'data',
        'observacao',
    ];

    /**
     * Conversão de tipos dos atributos.
     */
    protected $casts = [
        'data'  => 'date',
        'valor' => 'decimal:2',
    ];

    /**
     * Retorna o usuário dono da transação.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Retorna a categoria da transação.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}
