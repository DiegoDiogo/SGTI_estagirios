<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UsuarioSeeder::class,
            AtivoSeeder::class,
            ChamadoSeeder::class,
            InteracaoChamadoSeeder::class,
            DocumentoSeeder::class,
            EmprestimoSeeder::class,
            ConfiguracaoSeeder::class,
            LogVisualizacaoSeeder::class,
        ]);
    }
}