<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AtivoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChamadoController;
use App\Http\Controllers\Api\DocumentoController;
use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\ConfiguracaoController;
use App\Http\Controllers\Api\RelatorioController;
use App\Http\Controllers\Api\BackupController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware(['auth:sanctum'])->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [UsuarioController::class, 'updateProfile']);

    // Ativos
    Route::apiResource('ativos', AtivoController::class);
    Route::post('ativos/{id}/atribuir', [EmprestimoController::class, 'atribuir']);
    Route::post('ativos/{id}/devolver', [EmprestimoController::class, 'devolver']);
    Route::post('ativos/{id}/emprestar', [EmprestimoController::class, 'emprestar']);
    Route::get('ativos/{id}/historico', [EmprestimoController::class, 'historico']);

    // Chamados
    Route::apiResource('chamados', ChamadoController::class);
    Route::post('chamados/{id}/atribuir', [ChamadoController::class, 'atribuir']);
    Route::post('chamados/{id}/interacoes', [ChamadoController::class, 'addInteracao']);

    // Documentos
    Route::apiResource('documentos', DocumentoController::class);
    Route::get('documentos/{id}/download', [DocumentoController::class, 'download']);

    // Empréstimos
    Route::get('emprestimos', [EmprestimoController::class, 'index']);
    Route::get('emprestimos/ativos', [EmprestimoController::class, 'emprestimosAtivos']);
    Route::put('emprestimos/{id}', [EmprestimoController::class, 'update']);

    // Usuários (admin apenas)
    Route::apiResource('usuarios', UsuarioController::class)->middleware('role:admin');

    // Configurações (admin apenas)
    Route::get('configuracoes', [ConfiguracaoController::class, 'index']);
    Route::get('configuracoes/{chave}', [ConfiguracaoController::class, 'show']);
    Route::put('configuracoes/{chave}', [ConfiguracaoController::class, 'update'])->middleware('role:admin');

    // Relatórios
    Route::get('relatorios/inventario', [RelatorioController::class, 'inventario']);
    Route::get('relatorios/chamados', [RelatorioController::class, 'chamados']);

    // Backup (admin apenas)
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('backup', [BackupController::class, 'backup']);
        Route::get('backups', [BackupController::class, 'listBackups']);
        Route::get('backups/{filename}/download', [BackupController::class, 'download']);
        Route::delete('backups/{filename}', [BackupController::class, 'destroy']);
        Route::delete('backups/clean/old', [BackupController::class, 'cleanOld']);
    });
});
