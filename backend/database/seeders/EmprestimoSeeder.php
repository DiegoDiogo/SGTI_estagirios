<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmprestimoSeeder extends Seeder
{
    public function run()
    {
        DB::table('emprestimos')->insert([
            [
                'ativo_id' => 2, // HP EliteBook
                'usuario_id' => 11, // Juliana - Comercial
                'data_atribuicao' => '2025-05-01',
                'data_prevista_devolucao' => '2025-12-31',
                'data_devolucao' => null,
                'status' => 'atribuido',
                'observacao' => 'Notebook para trabalho remoto',
                'registrado_por' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ativo_id' => 7, // Mouse Logitech
                'usuario_id' => 10, // Ricardo - Financeiro
                'data_atribuicao' => '2025-05-10',
                'data_prevista_devolucao' => '2025-06-10',
                'data_devolucao' => null,
                'status' => 'atrasado',
                'observacao' => 'Mouse ergonômico',
                'registrado_por' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ativo_id' => 11, // Roteador TP-Link
                'usuario_id' => 12, // Luciano - Marketing
                'data_atribuicao' => '2025-05-14',
                'data_prevista_devolucao' => '2025-05-28',
                'data_devolucao' => null,
                'status' => 'atribuido',
                'observacao' => 'Para evento de marketing',
                'registrado_por' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ativo_id' => 1, // Dell OptiPlex
                'usuario_id' => 13, // Cristina - Jurídico
                'data_atribuicao' => '2025-04-01',
                'data_prevista_devolucao' => '2025-05-01',
                'data_devolucao' => '2025-04-28',
                'status' => 'devolvido',
                'observacao' => 'Computador para estagiária - devolvido antes do prazo',
                'registrado_por' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ativo_id' => 4, // MacBook Pro
                'usuario_id' => 9, // Ana - RH
                'data_atribuicao' => '2025-05-15',
                'data_prevista_devolucao' => '2025-06-15',
                'data_devolucao' => null,
                'status' => 'atribuido',
                'observacao' => 'Teste para área de desenvolvimento',
                'registrado_por' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}