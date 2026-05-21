<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        DB::table('usuarios')->insert([
            // Administradores
            [
                'nome' => 'Administrador Master',
                'email' => 'admin@sgtidb.com',
                'senha' => Hash::make('admin123'),
                'perfil' => 'admin',
                'setor' => 'Tecnologia da Informação',
                'telefone' => '(11) 99999-0001',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Carlos Silva',
                'email' => 'carlos.admin@sgtidb.com',
                'senha' => Hash::make('admin123'),
                'perfil' => 'admin',
                'setor' => 'Diretoria',
                'telefone' => '(11) 99999-0002',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Técnicos
            [
                'nome' => 'Roberto Almeida',
                'email' => 'roberto.tecnico@sgtidb.com',
                'senha' => Hash::make('tecnico123'),
                'perfil' => 'tecnico',
                'setor' => 'Suporte Técnico',
                'telefone' => '(11) 99999-1001',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Fernanda Lima',
                'email' => 'fernanda.tecnico@sgtidb.com',
                'senha' => Hash::make('tecnico123'),
                'perfil' => 'tecnico',
                'setor' => 'Infraestrutura',
                'telefone' => '(11) 99999-1002',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Marcos Souza',
                'email' => 'marcos.tecnico@sgtidb.com',
                'senha' => Hash::make('tecnico123'),
                'perfil' => 'tecnico',
                'setor' => 'Redes',
                'telefone' => '(11) 99999-1003',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Patrícia Oliveira',
                'email' => 'patricia.tecnico@sgtidb.com',
                'senha' => Hash::make('tecnico123'),
                'perfil' => 'tecnico',
                'setor' => 'Desenvolvimento',
                'telefone' => '(11) 99999-1004',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Estagiários
            [
                'nome' => 'João Santos',
                'email' => 'joao.estagiario@sgtidb.com',
                'senha' => Hash::make('estagiario123'),
                'perfil' => 'estagiario',
                'setor' => 'Suporte Técnico',
                'telefone' => '(11) 99999-2001',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Maria Costa',
                'email' => 'maria.estagiario@sgtidb.com',
                'senha' => Hash::make('estagiario123'),
                'perfil' => 'estagiario',
                'setor' => 'Infraestrutura',
                'telefone' => '(11) 99999-2002',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Solicitantes
            [
                'nome' => 'Ana Paula Ferreira',
                'email' => 'ana.solicitante@sgtidb.com',
                'senha' => Hash::make('solicitante123'),
                'perfil' => 'solicitante',
                'setor' => 'Recursos Humanos',
                'telefone' => '(11) 99999-3001',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Ricardo Mendes',
                'email' => 'ricardo.solicitante@sgtidb.com',
                'senha' => Hash::make('solicitante123'),
                'perfil' => 'solicitante',
                'setor' => 'Financeiro',
                'telefone' => '(11) 99999-3002',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Juliana Costa',
                'email' => 'juliana.solicitante@sgtidb.com',
                'senha' => Hash::make('solicitante123'),
                'perfil' => 'solicitante',
                'setor' => 'Comercial',
                'telefone' => '(11) 99999-3003',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Luciano Rocha',
                'email' => 'luciano.solicitante@sgtidb.com',
                'senha' => Hash::make('solicitante123'),
                'perfil' => 'solicitante',
                'setor' => 'Marketing',
                'telefone' => '(11) 99999-3004',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Cristina Lopes',
                'email' => 'cristina.solicitante@sgtidb.com',
                'senha' => Hash::make('solicitante123'),
                'perfil' => 'solicitante',
                'setor' => 'Jurídico',
                'telefone' => '(11) 99999-3005',
                'ativo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}