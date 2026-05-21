<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Emprestimo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'emprestimos';
    
    protected $fillable = [
        'ativo_id', 'usuario_id', 'data_atribuicao', 'data_prevista_devolucao',
        'data_devolucao', 'status', 'observacao', 'registrado_por'
    ];

    protected $casts = [
        'data_atribuicao' => 'date',
        'data_prevista_devolucao' => 'date',
        'data_devolucao' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relacionamentos
    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    // Scopes
    public function scopeAtivo($query)
    {
        return $query->where('status', 'atribuido');
    }

    public function scopeAtrasado($query)
    {
        return $query->where('status', 'atrasado')
            ->orWhere(function($q) {
                $q->where('status', 'atribuido')
                  ->where('data_prevista_devolucao', '<', now());
            });
    }
}