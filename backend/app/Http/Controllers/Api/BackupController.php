<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BackupController extends Controller
{
    public function __construct()
    {
        // O middleware 'role:admin' será aplicado nas rotas
        // Ex: Route::get('backup', [BackupController::class, 'backup'])->middleware('role:admin');
    }

    /**
     * Realizar backup do banco de dados
     */
    public function backup()
    {
        try {
            // Verificar se o mysqldump está disponível
            $whichMysqldump = shell_exec('which mysqldump');
            if (empty($whichMysqldump)) {
                return response()->json([
                    'error' => 'mysqldump não encontrado no sistema. Verifique a instalação do MySQL.'
                ], 500);
            }

            $database = DB::connection()->getDatabaseName();
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            
            // Nome do arquivo com timestamp
            $filename = 'backup_' . date('Y-m-d_His') . '.sql';
            $path = storage_path("app/backups/{$filename}");
            
            // Criar diretório se não existir
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }
            
            // Comando mysqldump com opções de segurança
            $command = sprintf(
                'mysqldump --user=%s --password=%s --host=%s --single-transaction --routines --triggers %s > %s 2>&1',
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                escapeshellarg($database),
                escapeshellarg($path)
            );
            
            exec($command, $output, $result);
            
            if ($result !== 0) {
                $errorMsg = implode("\n", $output);
                Log::error('Falha no backup', ['error' => $errorMsg]);
                
                return response()->json([
                    'error' => 'Falha ao gerar backup',
                    'details' => $errorMsg
                ], 500);
            }
            
            // Verificar se o arquivo foi criado e tem conteúdo
            if (!file_exists($path) || filesize($path) === 0) {
                return response()->json([
                    'error' => 'Arquivo de backup gerado está vazio'
                ], 500);
            }
            
            // Registrar no activity log (se o pacote Spatie estiver instalado)
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'backup_file' => $filename,
                        'size' => filesize($path)
                    ])
                    ->log('Backup do banco de dados realizado');
            }
            
            // Retornar o arquivo para download e deletar após envio
            return response()->download($path)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            Log::error('Erro ao gerar backup', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Erro interno ao gerar backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar backups disponíveis
     */
    public function listBackups()
    {
        try {
            $backupDir = storage_path('app/backups');
            
            if (!is_dir($backupDir)) {
                return response()->json([
                    'success' => true,
                    'backups' => [],
                    'message' => 'Nenhum backup encontrado'
                ]);
            }
            
            $files = glob($backupDir . '/backup_*.sql');
            
            if (empty($files)) {
                return response()->json([
                    'success' => true,
                    'backups' => [],
                    'message' => 'Nenhum backup encontrado'
                ]);
            }
            
            // Ordenar por data (mais recente primeiro)
            usort($files, function($a, $b) {
                return filemtime($b) - filemtime($a);
            });
            
            $backups = array_map(function($file) {
                return [
                    'nome' => basename($file),
                    'tamanho' => $this->formatBytes(filesize($file)),
                    'tamanho_bytes' => filesize($file),
                    'data' => date('Y-m-d H:i:s', filemtime($file)),
                    'data_timestamp' => filemtime($file),
                    'path' => $file
                ];
            }, $files);
            
            $totalSize = array_sum(array_column($backups, 'tamanho_bytes'));
            
            return response()->json([
                'success' => true,
                'backups' => $backups,
                'total' => count($backups),
                'total_size' => $this->formatBytes($totalSize),
                'disk_free' => $this->formatBytes(disk_free_space($backupDir))
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao listar backups', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erro ao listar backups: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Baixar um backup específico
     */
    public function download($filename)
    {
        try {
            // Validar nome do arquivo (evitar path traversal)
            if (!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{6}\.sql$/', $filename)) {
                return response()->json([
                    'error' => 'Nome de arquivo inválido'
                ], 400);
            }
            
            $path = storage_path("app/backups/{$filename}");
            
            if (!file_exists($path)) {
                return response()->json([
                    'error' => 'Arquivo de backup não encontrado'
                ], 404);
            }
            
            return response()->download($path);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao baixar backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deletar um backup específico
     */
    public function destroy($filename)
    {
        try {
            // Validar nome do arquivo
            if (!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{6}\.sql$/', $filename)) {
                return response()->json([
                    'error' => 'Nome de arquivo inválido'
                ], 400);
            }
            
            $path = storage_path("app/backups/{$filename}");
            
            if (!file_exists($path)) {
                return response()->json([
                    'error' => 'Arquivo de backup não encontrado'
                ], 404);
            }
            
            $size = filesize($path);
            unlink($path);
            
            // Registrar atividade
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'backup_file' => $filename,
                        'size' => $size
                    ])
                    ->log('Backup removido');
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Backup removido com sucesso'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao remover backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Limpar backups antigos (mais de 30 dias)
     */
    public function cleanOld()
    {
        try {
            $backupDir = storage_path('app/backups');
            
            if (!is_dir($backupDir)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Nenhum backup encontrado para limpeza'
                ]);
            }
            
            $files = glob($backupDir . '/backup_*.sql');
            $deleted = 0;
            $deletedSize = 0;
            $thirtyDaysAgo = strtotime('-30 days');
            
            foreach ($files as $file) {
                if (filemtime($file) < $thirtyDaysAgo) {
                    $deletedSize += filesize($file);
                    unlink($file);
                    $deleted++;
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => "{$deleted} backups antigos removidos",
                'deleted_count' => $deleted,
                'freed_space' => $this->formatBytes($deletedSize)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao limpar backups: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Formatar bytes para formato legível
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}