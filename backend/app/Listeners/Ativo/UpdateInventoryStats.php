<?php
// app/Listeners/Ativo/UpdateInventoryStats.php

namespace App\Listeners\Ativo;

use App\Events\Ativo\AtivoEmprestado;
use App\Models\EstatisticaInventario;
use Illuminate\Support\Facades\Cache;

class UpdateInventoryStats
{
    public function handle(AtivoEmprestado $event): void
    {
        // Atualizar estatísticas em cache/banco
        Cache::increment('ativos_emprestados');
        Cache::decrement('ativos_disponiveis');
        
        // Ou atualizar tabela de estatísticas
        EstatisticaInventario::updateOrCreate(
            ['data' => now()->toDateString()],
            ['emprestados' => \DB::raw('emprestados + 1')]
        );
    }
}