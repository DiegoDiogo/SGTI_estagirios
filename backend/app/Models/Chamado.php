<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chamado extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'chamados';

    protected $fillable = [
        'solicitante_id',
        'responsavel_id',
        'titulo',
        'descricao',
        'prioridade',
        'status',
        'categoria',
        'resolucao',
        'fechado_por',
        'fechado_em'
    ];

    protected $casts = [
        'fechado_em' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relacionamentos
    public function solicitante()
    {
        return $this->belongsTo(User::class, 'solicitante_id');
    }

    public function responsavel()
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function fechadoPor()
    {
        return $this->belongsTo(User::class, 'fechado_por');
    }

    public function interacoes()
    {
        return $this->hasMany(InteracaoChamado::class, 'chamado_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'chamado_id');
    }

    // Scopes
    public function scopeAberto($query)
    {
        return $query->where('status', 'aberto');
    }

    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopeByPrioridade($query, $prioridade)
    {
        return $query->where('prioridade', $prioridade);
    }

    public function scopeByTecnico($query, $tecnicoId)
    {
        return $query->where('responsavel_id', $tecnicoId);
    }

    // Attributes
    public function getPrioridadeColorAttribute()
    {
        return match ($this->prioridade) {
            'baixa' => 'success',
            'media' => 'primary',
            'alta' => 'warning',
            'urgente' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'aberto' => 'danger',
            'em_andamento' => 'warning',
            'resolvido' => 'info',
            'fechado' => 'success',
            default => 'secondary'
        };
    }
}
