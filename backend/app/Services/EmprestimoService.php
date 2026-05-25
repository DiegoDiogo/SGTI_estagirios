<?php

namespace App\Services;

use App\Models\Emprestimo;
use App\Models\User;
use App\Repositories\Contracts\EmprestimoRepositoryInterface;
use App\Repositories\Contracts\AtivoRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmprestimoService
{
    public function __construct(
        private AtivoRepositoryInterface $ativoRepository,
        private EmprestimoRepositoryInterface $emprestimoRepository
    ) {}
    
    /**
     * Emprestar ativo
     */
    public function emprestar(int $ativoId, int $usuarioId, ?string $dataPrevistaDevolucao = null, ?User $usuario = null): Emprestimo
    {
        // Buscar ativo
        $ativo = $this->ativoRepository->find($ativoId);
        
        if (!$ativo) {
            throw new \Exception('Ativo não encontrado');
        }
        
        // Validar disponibilidade
        if ($ativo->situacao !== 'disponivel') {
            throw new \Exception('Ativo não está disponível para empréstimo');
        }
        
        DB::beginTransaction();
        
        try {
            // Criar empréstimo
            $emprestimo = $this->emprestimoRepository->create([
                'ativo_id' => $ativo->id,
                'usuario_id' => $usuarioId,
                'data_atribuicao' => now()->toDateString(),
                'data_prevista_devolucao' => $dataPrevistaDevolucao,
                'status' => 'atribuido',
                'registrado_por' => $usuario->id
            ]);
            
            // Atualizar situação do ativo
            $this->ativoRepository->updateSituacao($ativo, 'emprestado');
            
            Log::info('Empréstimo realizado', [
                'ativo_id' => $ativo->id,
                'usuario_id' => $usuarioId,
                'emprestimo_id' => $emprestimo->id
            ]);
            
            DB::commit();
            return $emprestimo;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao realizar empréstimo: ' . $e->getMessage());
        }
    }
    
    /**
     * Devolver ativo
     */
    public function devolver(int $emprestimoId): Emprestimo
    {
        // Buscar empréstimo
        $emprestimo = $this->emprestimoRepository->findWithAtivo($emprestimoId);
        
        if (!$emprestimo) {
            throw new \Exception('Empréstimo não encontrado');
        }
        
        if ($emprestimo->status === 'devolvido') {
            throw new \Exception('Este empréstimo já foi devolvido');
        }
        
        $ativo = $emprestimo->ativo;
        
        DB::beginTransaction();
        
        try {
            // Atualizar empréstimo
            $this->emprestimoRepository->update($emprestimo, [
                'data_devolucao' => now()->toDateString(),
                'status' => 'devolvido'
            ]);
            
            // Atualizar situação do ativo
            $this->ativoRepository->updateSituacao($ativo, 'disponivel');
            
            Log::info('Ativo devolvido', [
                'ativo_id' => $ativo->id,
                'emprestimo_id' => $emprestimo->id
            ]);
            
            DB::commit();
            return $emprestimo;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao registrar devolução: ' . $e->getMessage());
        }
    }
}