<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogVisualizacao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'logs_visualizacao';
    
    protected $fillable = [
        'usuario_id', 'tipo_alvo', 'alvo_id', 'ip_address', 'user_agent'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relacionamento
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Relacionamento polimórfico manual
    public function alvo()
    {
        return match($this->tipo_alvo) {
            'chamado' => $this->belongsTo(Chamado::class, 'alvo_id'),
            'documento' => $this->belongsTo(Documento::class, 'alvo_id'),
            'usuario' => $this->belongsTo(User::class, 'alvo_id'),
            'ativo' => $this->belongsTo(Ativo::class, 'alvo_id'),
            default => null
        };
    }
}