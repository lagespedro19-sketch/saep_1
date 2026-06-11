<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Produto extends Model
{
    protected $table = 'produtos';

    protected $fillable = [
        'nome',
        'codigo',
        'fabricante',
        'preco',
        'quantidade',
        'estoque_minimo',
        'numero_serie',
        'compatibilidade',
        'vida_util_horas',
        'localizacao',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
    ];

    /**
     * Relacionamento com estoque
     */
    public function estoque(): HasOne
    {
        return $this->hasOne(Estoque::class);
    }

    /**
     * Relacionamento com movimentações
     */
    public function movimentacoes(): HasMany
    {
        return $this->hasMany(Movimentacao::class);
    }
}