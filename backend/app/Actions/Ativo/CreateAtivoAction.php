<?php
// app/Actions/Ativo/CreateAtivoAction.php

namespace App\Actions\Ativo;

use App\DTOs\Ativo\AtivoDTO;
use App\Models\Ativo;
use App\Events\Ativo\AtivoCreated;
use Illuminate\Support\Facades\DB;

class CreateAtivoAction
{
    public function execute(AtivoDTO $dto): Ativo
    {
        DB::beginTransaction();
        
        try {
            $ativo = Ativo::create($dto->toArray());
            
            event(new AtivoCreated($ativo));
            
            DB::commit();
            return $ativo;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Erro ao criar ativo: ' . $e->getMessage());
        }
    }
}