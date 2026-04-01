<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model de Categoria Financeira
 * Representa as categorias para classificação de transações.
 */
class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'nome',
        'tipo',
    ];

    /**
     * Retorna as transações associadas a esta categoria.
     */
    public function transacoes(): HasMany
    {
        return $this->hasMany(Transacao::class);
    }
}
