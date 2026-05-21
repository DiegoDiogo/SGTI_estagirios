<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InteracaoChamadoSeeder extends Seeder
{
    public function run()
    {
        DB::table('interacoes_chamado')->insert([
            // Chamado 1
            [
                'chamado_id' => 1,
                'usuario_id' => 3,
                'mensagem' => 'Vou analisar o computador hoje à tarde',
                'tipo' => 'comentario',
                'created_at' => now()->subDays(9),
                'updated_at' => now()->subDays(9),
            ],
            [
                'chamado_id' => 1,
                'usuario_id' => 3,
                'mensagem' => 'Status alterado de aberto para em_andamento',
                'tipo' => 'atualizacao_status',
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(8),
            ],
            [
                'chamado_id' => 1,
                'usuario_id' => 3,
                'mensagem' => 'Drivers atualizados e limpeza realizada. Computador voltou ao normal.',
                'tipo' => 'comentario',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            // Chamado 2
            [
                'chamado_id' => 2,
                'usuario_id' => 4,
                'mensagem' => 'Verificando acesso no sistema ERP',
                'tipo' => 'comentario',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
            [
                'chamado_id' => 2,
                'usuario_id' => 4,
                'mensagem' => 'Senha resetada e acesso liberado. Usuário testado com sucesso.',
                'tipo' => 'comentario',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            // Chamado 3
            [
                'chamado_id' => 3,
                'usuario_id' => 5,
                'mensagem' => 'Status alterado de aberto para em_andamento',
                'tipo' => 'atualizacao_status',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'chamado_id' => 3,
                'usuario_id' => 5,
                'mensagem' => 'Impressora com problema no driver. Baixando nova versão.',
                'tipo' => 'comentario',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}