<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model de Arquivo de Upload
 * Representa um arquivo enviado pelo usuário (extrato ou relatório fiscal).
 */
class ArquivoUpload extends Model
{
    use HasFactory;

    protected $table = 'arquivos_uploads';

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'user_id',
        'nome_arquivo',
        'tipo',
        'caminho',
        'extensao',
        'tamanho',
    ];

    /**
     * Retorna o usuário que fez o upload.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Retorna o tamanho formatado do arquivo.
     */
    public function tamanhoFormatado(): string
    {
        $bytes = $this->tamanho;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
