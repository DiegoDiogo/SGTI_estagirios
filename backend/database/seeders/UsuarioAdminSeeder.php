<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usuarios')->insert([
            'nome' => 'Administrador',
            'email' => 'admin@sgti.com.br',
            'senha' => Hash::make('admin123'),
            'perfil' => 'admin',
            'setor' => 'TI',
            'telefone' => '(11) 99999-9999',
            'ativo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
