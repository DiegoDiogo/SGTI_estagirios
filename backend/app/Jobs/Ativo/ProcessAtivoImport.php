<?php
// app/Jobs/Ativo/ProcessAtivoImport.php

namespace App\Jobs\Ativo;

use App\DTOs\Ativo\AtivoDTO;
use App\Models\User;
use App\Services\AtivoService;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessAtivoImport implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private array $dados,
        private int $usuarioId
    ) {}

    public function handle(AtivoService $service): void
    {
        $importados = 0;
        $erros = [];
        
        foreach ($this->dados as $linha => $dados) {
            try {
                $dto = AtivoDTO::fromArray($dados);
                $service->criar($dto, User::find($this->usuarioId));
                $importados++;
            } catch (\Exception $e) {
                $erros[] = "Linha {$linha}: {$e->getMessage()}";
            }
        }
        
        // Notificar usuário sobre resultado
        \Log::info('Importação de ativos finalizada', [
            'usuario_id' => $this->usuarioId,
            'importados' => $importados,
            'erros' => count($erros)
        ]);
    }
}