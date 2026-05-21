<?php
// app/Console/Commands/Ativo/GenerateAtivoReportCommand.php

namespace App\Console\Commands\Ativo;

use App\DTOs\Ativo\AtivoFiltersDTO;
use App\Services\AtivoService;
use App\Exports\AtivosExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Console\Command;

class GenerateAtivoReportCommand extends Command
{
    protected $signature = 'ativo:report 
                            {format=pdf : Formato do relatório (pdf, excel, csv)}
                            {--email= : Email para enviar o relatório}';
    
    protected $description = 'Gera relatório de ativos';

    public function handle(AtivoService $service): int
    {
        $this->info('Gerando relatório de ativos...');
        
        $ativos = $service->listar(new AtivoFiltersDTO());
        
        $filename = "ativos_relatorio_" . now()->format('Ymd_His');
        
        switch ($this->argument('format')) {
            case 'pdf':
                $path = $this->gerarPDF($ativos, $filename);
                break;
            case 'excel':
                $path = Excel::store(new AtivosExport($ativos), "{$filename}.xlsx");
                break;
            default:
                $this->error('Formato inválido');
                return Command::FAILURE;
        }
        
        $this->info("Relatório gerado: {$path}");
        
        if ($email = $this->option('email')) {
            \Mail::to($email)->send(new AtivoReportMail($path));
            $this->info("Relatório enviado para {$email}");
        }
        
        return Command::SUCCESS;
    }
}