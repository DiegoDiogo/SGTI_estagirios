<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentoSeeder extends Seeder
{
    public function run()
    {
        DB::table('documentos')->insert([
            [
                'nome' => 'Manual Dell OptiPlex 7080',
                'tipo' => 'manual',
                'arquivo' => 'documentos/manuais/dell_optiplex_7080.pdf',
                'tamanho' => 2457600,
                'mime_type' => 'application/pdf',
                'versao' => 1,
                'uploaded_by' => 1,
                'chamado_id' => null,
                'ativo_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Driver HP EliteBook 840',
                'tipo' => 'driver',
                'arquivo' => 'documentos/drivers/hp_elitebook_840_driver.zip',
                'tamanho' => 52428800,
                'mime_type' => 'application/zip',
                'versao' => 2,
                'uploaded_by' => 3,
                'chamado_id' => null,
                'ativo_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Procedimento Backup Sistema',
                'tipo' => 'procedimento',
                'arquivo' => 'documentos/procedimentos/backup_sistema.pdf',
                'tamanho' => 1024000,
                'mime_type' => 'application/pdf',
                'versao' => 3,
                'uploaded_by' => 2,
                'chamado_id' => null,
                'ativo_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Guia Rápido Windows 11',
                'tipo' => 'manual',
                'arquivo' => 'documentos/manuais/windows11_guia.pdf',
                'tamanho' => 512000,
                'mime_type' => 'application/pdf',
                'versao' => 1,
                'uploaded_by' => 1,
                'chamado_id' => null,
                'ativo_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Solução Problema ERP',
                'tipo' => 'procedimento',
                'arquivo' => 'documentos/procedimentos/erp_solucao.pdf',
                'tamanho' => 204800,
                'mime_type' => 'application/pdf',
                'versao' => 1,
                'uploaded_by' => 4,
                'chamado_id' => 2,
                'ativo_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Manual Switch Cisco',
                'tipo' => 'manual',
                'arquivo' => 'documentos/manuais/cisco_switch.pdf',
                'tamanho' => 3670016,
                'mime_type' => 'application/pdf',
                'versao' => 1,
                'uploaded_by' => 5,
                'chamado_id' => null,
                'ativo_id' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}