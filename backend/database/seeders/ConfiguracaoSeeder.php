<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracaoSeeder extends Seeder
{
    public function run()
    {
        DB::table('configuracoes')->insert([
            [
                'chave' => 'sistema_nome',
                'valor' => 'SGTI - Sistema de Gestão de TI',
                'tipo' => 'texto',
                'descricao' => 'Nome do sistema exibido no header',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'sistema_versao',
                'valor' => '1.0.0',
                'tipo' => 'texto',
                'descricao' => 'Versão atual do sistema',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'email_suporte',
                'valor' => 'suporte@sgtidb.com',
                'tipo' => 'texto',
                'descricao' => 'Email para contato de suporte',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'tempo_sessao_minutos',
                'valor' => '30',
                'tipo' => 'numero',
                'descricao' => 'Tempo de expiração da sessão em minutos',
                'updated_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'backup_automatico',
                'valor' => 'true',
                'tipo' => 'booleano',
                'descricao' => 'Ativar backup automático diário',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'limite_registros_paginacao',
                'valor' => '15',
                'tipo' => 'numero',
                'descricao' => 'Quantidade padrão de registros por página',
                'updated_by' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'tema_escuro',
                'valor' => 'false',
                'tipo' => 'booleano',
                'descricao' => 'Ativar tema escuro por padrão',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'notificacao_email',
                'valor' => 'true',
                'tipo' => 'booleano',
                'descricao' => 'Enviar notificações por email',
                'updated_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'horario_backup',
                'valor' => '02:00',
                'tipo' => 'texto',
                'descricao' => 'Horário de execução do backup automático',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'chave' => 'dias_retencao_backup',
                'valor' => '30',
                'tipo' => 'numero',
                'descricao' => 'Dias para manter backups antigos',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}