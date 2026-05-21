<?php
// app/Jobs/Ativo/CheckGarantiaVencida.php

namespace App\Jobs\Ativo;

use App\Models\Ativo;
use App\Notifications\Ativo\AtivoGarantiaVencendoNotification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckGarantiaVencida implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        // Ativos com garantia vencendo em 30 dias
        $vencendo = Ativo::whereNotNull('garantia_ate')
            ->where('garantia_ate', '<=', now()->addDays(30))
            ->where('garantia_ate', '>=', now())
            ->get();
        
        // Ativos com garantia já vencida
        $vencidas = Ativo::whereNotNull('garantia_ate')
            ->where('garantia_ate', '<', now())
            ->get();
        
        // Notificar admins
        $admins = User::where('perfil', 'admin')->get();
        
        foreach ($admins as $admin) {
            $admin->notify(new AtivoGarantiaVencendoNotification($vencendo, $vencidas));
        }
        
        // Log do job
        \Log::info('Job CheckGarantiaVencida executado', [
            'vencendo' => $vencendo->count(),
            'vencidas' => $vencidas->count()
        ]);
    }
}