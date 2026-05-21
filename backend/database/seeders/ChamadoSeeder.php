<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChamadoSeeder extends Seeder
{
    public function run()
    {
        DB::table('chamados')->insert([
            [
                'solicitante_id' => 9, // Ana - RH
                'responsavel_id' => 3, // Roberto - Técnico
                'titulo' => 'Computador lento',
                'descricao' => 'O computador está muito lento desde a atualização do Windows',
                'prioridade' => 'media',
                'status' => 'resolvido',
                'categoria' => 'Hardware',
                'resolucao' => 'Atualizado drivers e removido arquivos temporários',
                'fechado_por' => 3,
                'fechado_em' => now()->subDays(5),
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(5),
            ],
            [
                'solicitante_id' => 10, // Ricardo - Financeiro
                'responsavel_id' => 4, // Fernanda - Técnica
                'titulo' => 'Acesso ao sistema ERP',
                'descricao' => 'Não consigo acessar o sistema ERP, aparece erro de login',
                'prioridade' => 'urgente',
                'status' => 'fechado',
                'categoria' => 'Software',
                'resolucao' => 'Resetada senha do usuário e liberado acesso',
                'fechado_por' => 4,
                'fechado_em' => now()->subDays(3),
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(3),
            ],
            [
                'solicitante_id' => 11, // Juliana - Comercial
                'responsavel_id' => 5, // Marcos - Técnico
                'titulo' => 'Impressora não imprime',
                'descricao' => 'A impressora da sala comercial parou de funcionar',
                'prioridade' => 'alta',
                'status' => 'em_andamento',
                'categoria' => 'Periférico',
                'resolucao' => null,
                'fechado_por' => null,
                'fechado_em' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now(),
            ],
            [
                'solicitante_id' => 12, // Luciano - Marketing
                'responsavel_id' => null,
                'titulo' => 'Adobe não abre',
                'descricao' => 'Photoshop está fechando sozinho ao abrir arquivos grandes',
                'prioridade' => 'media',
                'status' => 'aberto',
                'categoria' => 'Software',
                'resolucao' => null,
                'fechado_por' => null,
                'fechado_em' => null,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'solicitante_id' => 13, // Cristina - Jurídico
                'responsavel_id' => 6, // Patrícia - Técnica
                'titulo' => 'Teclado não funciona',
                'descricao' => 'Algumas teclas do teclado não estão respondendo',
                'prioridade' => 'baixa',
                'status' => 'resolvido',
                'categoria' => 'Periférico',
                'resolucao' => 'Teclado substituído por um novo',
                'fechado_por' => 6,
                'fechado_em' => now()->subHours(5),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subHours(5),
            ],
            [
                'solicitante_id' => 9,
                'responsavel_id' => 3,
                'titulo' => 'Email com lentidão',
                'descricao' => 'Outlook está demorando muito para enviar emails',
                'prioridade' => 'media',
                'status' => 'em_andamento',
                'categoria' => 'Software',
                'resolucao' => null,
                'fechado_por' => null,
                'fechado_em' => null,
                'created_at' => now()->subHours(10),
                'updated_at' => now()->subHours(8),
            ],
            [
                'solicitante_id' => 10,
                'responsavel_id' => null,
                'titulo' => 'Mouse sem fio descarregando rápido',
                'descricao' => 'A bateria do mouse está durando apenas 2 dias',
                'prioridade' => 'baixa',
                'status' => 'aberto',
                'categoria' => 'Periférico',
                'resolucao' => null,
                'fechado_por' => null,
                'fechado_em' => null,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'solicitante_id' => 11,
                'responsavel_id' => 4,
                'titulo' => 'Internet caindo',
                'descricao' => 'A conexão com a internet cai várias vezes ao dia',
                'prioridade' => 'urgente',
                'status' => 'resolvido',
                'categoria' => 'Rede',
                'resolucao' => 'Reiniciado roteador e atualizado firmware',
                'fechado_por' => 4,
                'fechado_em' => now()->subDays(1),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(1),
            ],
            [
                'solicitante_id' => 12,
                'responsavel_id' => 5,
                'titulo' => 'Suporte para software de edição',
                'descricao' => 'Preciso de ajuda para instalar plugins no Premiere',
                'prioridade' => 'baixa',
                'status' => 'fechado',
                'categoria' => 'Software',
                'resolucao' => 'Plugins instalados e configurados',
                'fechado_por' => 5,
                'fechado_em' => now()->subDays(6),
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(6),
            ],
            [
                'solicitante_id' => 13,
                'responsavel_id' => null,
                'titulo' => 'Troca de monitor',
                'descricao' => 'Solicito a troca do monitor por um maior para trabalhar com documentos',
                'prioridade' => 'media',
                'status' => 'aberto',
                'categoria' => 'Hardware',
                'resolucao' => null,
                'fechado_por' => null,
                'fechado_em' => null,
                'created_at' => now()->subHours(3),
                'updated_at' => now()->subHours(3),
            ],
        ]);
    }
}