<?php
// app/Actions/Ativo/EmprestarAtivoAction.php

namespace App\Actions\Ativo;

use App\Models\Ativo;
use App\Models\User;
use App\Models\Emprestimo;
use App\Events\Ativo\AtivoEmprestado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmprestarAtivoAction
{
    public function execute(Ativo $ativo, User $usuario, ?string $dataPrevista = null): Emprestimo
    {
        if ($ativo->situacao !== 'disponivel') {
            throw new \Exception('Ativo não disponível');
        }
        
        DB::beginTransaction();
        
        try {
            $emprestimo = Emprestimo::create([
                'ativo_id' => $ativo->id,
                'usuario_id' => $usuario->id,
                'data_atribuicao' => now(),
                'data_prevista_devolucao' => $dataPrevista,
                'status' => 'atribuido',
                'registrado_por' => Auth::id(),
            ]);
            
            $ativo->update(['situacao' => 'emprestado']);
            
            event(new AtivoEmprestado($ativo, $usuario, $emprestimo));
            
            DB::commit();
            return $emprestimo;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao emprestar: ' . $e->getMessage());
        }
    }
}