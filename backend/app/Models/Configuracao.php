<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Configuracao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'configuracoes';
    
    protected $fillable = [
        'chave', 'valor', 'tipo', 'descricao', 'updated_by'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relacionamento
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Helper para get valor tipado
    public function getValorTipadoAttribute()
    {
        return match($this->tipo) {
            'numero' => (float) $this->valor,
            'booleano' => filter_var($this->valor, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($this->valor, true),
            default => $this->valor
        };
    }
}
