<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ==============================================
        // 1. Tabela: usuarios (RF015, RF016, RF017, RF018)
        // ==============================================
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('email', 100)->unique();
            $table->string('senha', 255);
            $table->enum('perfil', ['admin', 'tecnico', 'estagiario', 'solicitante']);
            $table->string('setor', 100)->nullable();
            $table->string('telefone', 20)->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // ==============================================
        // 2. Tabela: ativos (RF001, RF002, RF003, RF004, RF005, RF006)
        // ==============================================
        Schema::create('ativos', function (Blueprint $table) {
            $table->id();
            $table->enum('categoria', ['hardware', 'software', 'periferico', 'rede']);
            $table->string('marca', 50);
            $table->string('modelo', 100);
            $table->string('numero_serie', 50)->unique();
            $table->enum('situacao', ['disponivel', 'emprestado', 'manutencao', 'descartado'])->default('disponivel');
            $table->string('localizacao', 100)->nullable();
            $table->date('data_aquisicao')->nullable();
            $table->date('garantia_ate')->nullable();
            $table->text('observacoes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // ==============================================
        // 3. Tabela: emprestimos (RF004, RF005)
        // ==============================================
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ativo_id')->constrained('ativos')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->date('data_atribuicao');
            $table->date('data_prevista_devolucao')->nullable();
            $table->date('data_devolucao')->nullable();
            $table->enum('status', ['atribuido', 'devolvido', 'atrasado'])->default('atribuido');
            $table->text('observacao')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // ==============================================
        // 4. Tabela: chamados (RF007, RF008, RF009, RF010)
        // ==============================================
        Schema::create('chamados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitante_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('responsavel_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->string('titulo', 200);
            $table->text('descricao');
            $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente'])->default('media');
            $table->enum('status', ['aberto', 'em_andamento', 'resolvido', 'fechado'])->default('aberto');
            $table->string('categoria', 50)->nullable();
            $table->text('resolucao')->nullable();
            $table->foreignId('fechado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
            $table->timestamp('fechado_em')->nullable();
            $table->softDeletes();
        });

        // ==============================================
        // 5. Tabela: interacoes_chamado (RF008)
        // ==============================================
        Schema::create('interacoes_chamado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chamado_id')->constrained('chamados')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->text('mensagem');
            $table->enum('tipo', ['comentario', 'atualizacao_status', 'atribuicao'])->default('comentario');
            $table->string('anexo', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ==============================================
        // 6. Tabela: documentos (RF011, RF012, RF013, RF014)
        // ==============================================
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 200);
            $table->enum('tipo', ['manual', 'driver', 'procedimento', 'outro']);
            $table->string('arquivo', 255);
            $table->unsignedInteger('tamanho')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedInteger('versao')->default(1);
            $table->foreignId('uploaded_by')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('chamado_id')->nullable()->constrained('chamados')->nullOnDelete();
            $table->foreignId('ativo_id')->nullable()->constrained('ativos')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // ==============================================
        // 7. Tabela: logs_visualizacao (RF010, RF014, RF018)
        // ==============================================
        Schema::create('logs_visualizacao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->enum('tipo_alvo', ['chamado', 'documento', 'usuario', 'ativo']);
            $table->unsignedBigInteger('alvo_id');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para consultas rápidas
            $table->index(['tipo_alvo', 'alvo_id']);
        });

        // ==============================================
        // 8. Tabela: configs (opcional - para RF022, etc.)
        // ==============================================
        Schema::create('configuracoes', function (Blueprint $table) {
            $table->id();
            $table->string('chave', 100)->unique();
            $table->text('valor')->nullable();
            $table->enum('tipo', ['texto', 'numero', 'booleano', 'json'])->default('texto');
            $table->text('descricao')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // ==============================================
        // 9. Tabela: activity_log (Spatie Activitylog)
        // ==============================================
        // Esta tabela é criada pelo pacote Spatie
        // Comando: php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="migrations"
        // ==============================================
        // 10. Tabela: Sessions
        // ==============================================
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes');
        Schema::dropIfExists('logs_visualizacao');
        Schema::dropIfExists('documentos');
        Schema::dropIfExists('interacoes_chamado');
        Schema::dropIfExists('chamados');
        Schema::dropIfExists('emprestimos');
        Schema::dropIfExists('ativos');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('sessions');
    }
};