<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'documentos';
    
    protected $fillable = [
        'nome', 'tipo', 'arquivo', 'tamanho', 'mime_type', 'versao',
        'uploaded_by', 'chamado_id', 'ativo_id'
    ];

    protected $casts = [
        'tamanho' => 'integer',
        'versao' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relacionamentos
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function chamado()
    {
        return $this->belongsTo(Chamado::class, 'chamado_id');
    }

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id');
    }

    // Accessor para URL do arquivo
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->arquivo);
    }

    // Accessor para tamanho formatado
    public function getTamanhoFormatadoAttribute()
    {
        $bytes = $this->tamanho;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}