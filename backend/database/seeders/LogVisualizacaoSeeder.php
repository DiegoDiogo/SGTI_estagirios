<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LogVisualizacaoSeeder extends Seeder
{
    public function run()
    {
        DB::table('logs_visualizacao')->insert([
            // Visualizações de ativos
            [
                'usuario_id' => 9,
                'tipo_alvo' => 'ativo',
                'alvo_id' => 2,
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'usuario_id' => 3,
                'tipo_alvo' => 'ativo',
                'alvo_id' => 3,
                'ip_address' => '192.168.1.50',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'usuario_id' => 10,
                'tipo_alvo' => 'ativo',
                'alvo_id' => 7,
                'ip_address' => '192.168.1.101',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subHours(5),
                'updated_at' => now()->subHours(5),
            ],
            // Visualizações de chamados
            [
                'usuario_id' => 9,
                'tipo_alvo' => 'chamado',
                'alvo_id' => 1,
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'usuario_id' => 4,
                'tipo_alvo' => 'chamado',
                'alvo_id' => 2,
                'ip_address' => '192.168.1.51',
                'user_agent' => 'Mozilla/5.0 (Linux; Android 13)',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'usuario_id' => 11,
                'tipo_alvo' => 'chamado',
                'alvo_id' => 3,
                'ip_address' => '192.168.1.102',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],
            // Visualizações de usuários
            [
                'usuario_id' => 1,
                'tipo_alvo' => 'usuario',
                'alvo_id' => 9,
                'ip_address' => '192.168.1.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'usuario_id' => 2,
                'tipo_alvo' => 'usuario',
                'alvo_id' => 10,
                'ip_address' => '192.168.1.2',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => now()->subHours(10),
                'updated_at' => now()->subHours(10),
            ],
            // Visualizações de documentos
            [
                'usuario_id' => 5,
                'tipo_alvo' => 'documento',
                'alvo_id' => 3,
                'ip_address' => '192.168.1.52',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'usuario_id' => 12,
                'tipo_alvo' => 'documento',
                'alvo_id' => 1,
                'ip_address' => '192.168.1.103',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => now()->subHours(3),
                'updated_at' => now()->subHours(3),
            ],
        ]);
    }
}