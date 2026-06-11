<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estoque extends Model
{
    protected $table = 'estoques';

    protected $fillable = [
        'produto_id',
        'quantidade_atual',
        'data_atualizacao',
    ];

    protected $casts = [
        'data_atualizacao' => 'datetime',
    ];

    /**
     * Relacionamento com Produto
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }
}