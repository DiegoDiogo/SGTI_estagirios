<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ativo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ativos';
    protected $fillable = [
        'categoria',
        'marca',
        'modelo',
        'numero_serie',
        'situacao',
        'localizacao',
        'data_aquisicao',
        'garantia_ate',
        'observacoes',
        'created_by'
    ];

    protected $casts = [
        'data_aquisicao' => 'date',
        'garantia_ate' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function emprestimos()
    {
        return $this->hasMany(Emprestimo::class, 'ativo_id');
    }

    public function emprestimoAtivo()
    {
        return $this->hasOne(Emprestimo::class, 'ativo_id')
            ->where('status', 'atribuido')
            ->whereNull('data_devolucao');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'ativo_id');
    }

    public function scopeDisponivel($query)
    {
        return $query->where('situacao', 'disponivel');
    }

    public function scopeByCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function getStatusColorAttribute()
    {
        return match ($this->situacao) {
            'disponivel' => 'success',
            'emprestado' => 'warning',
            'manutencao' => 'info',
            'descartado' => 'danger',
            default => 'secondary'
        };
    }

    public function estaNaGarantia(): bool
    {
        if (!$this->garantiaAte) {
            return false;
        }

        return now()->lessThanOrEqualTo($this->garantiaAte);
    }

    public function getIdadeEmDias(): ?int
    {
        if (!$this->data_aquisicao) {
            return null;
        }
        return $this->data_aquisicao->diffInDays(now());
    }
}
