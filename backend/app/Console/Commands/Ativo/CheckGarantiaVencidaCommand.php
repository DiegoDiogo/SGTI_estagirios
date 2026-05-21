<?php
// app/Console/Commands/Ativo/CheckGarantiaVencidaCommand.php

namespace App\Console\Commands\Ativo;

use App\Jobs\Ativo\CheckGarantiaVencida;
use Illuminate\Console\Command;

class CheckGarantiaVencidaCommand extends Command
{
    protected $signature = 'ativo:check-garantia
                            {--notify : Enviar notificações}
                            {--days=30 : Dias para considerar vencendo}';
    
    protected $description = 'Verifica ativos com garantia vencendo ou vencida';

    public function handle(): int
    {
        $this->info('Verificando garantias...');
        
        // Disparar job
        CheckGarantiaVencida::dispatch();
        
        if ($this->option('notify')) {
            $this->info('Notificações serão enviadas');
        }
        
        $this->info('Job despachado com sucesso!');
        
        return Command::SUCCESS;
    }
}