<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ativo;
use App\Models\Chamado;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class RelatorioController extends Controller
{
    public function __construct()
    {
       
    }

    // Relatório de inventário
    public function inventario(Request $request)
    {
        $query = Ativo::query();
        
        if ($request->has('categoria')) {
            $query->where('categoria', $request->categoria);
        }
        
        if ($request->has('situacao')) {
            $query->where('situacao', $request->situacao);
        }
        
        $ativos = $query->with('createdBy')->get();
        
        $resumo = [
            'total' => $ativos->count(),
            'por_categoria' => $ativos->groupBy('categoria')->map->count(),
            'por_situacao' => $ativos->groupBy('situacao')->map->count(),
            'ativos' => $ativos
        ];
        
        if ($request->input('format') === 'pdf') {
            $pdf = pdf::loadView('relatorios.inventario', compact('resumo'));
            return $pdf->download('inventario.pdf');
        }
        
        if ($request->input('format') === 'csv') {
            return $this->exportToCsv($ativos, 'inventario');
        }
        
        return response()->json($resumo);
    }

    // Relatório de chamados
    public function chamados(Request $request)
    {
        $query = Chamado::with('solicitante', 'responsavel');
        
        if ($request->has('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }
        
        if ($request->has('data_fim')) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('tecnico_id')) {
            $query->where('responsavel_id', $request->tecnico_id);
        }
        
        $chamados = $query->get();
        
        $resumo = [
            'total' => $chamados->count(),
            'por_status' => $chamados->groupBy('status')->map->count(),
            'por_prioridade' => $chamados->groupBy('prioridade')->map->count(),
            'tempo_medio_resolucao' => $this->calcularTempoMedioResolucao($chamados),
            'chamados' => $chamados
        ];
        
        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('relatorios.chamados', compact('resumo'));
            return $pdf->download('chamados.pdf');
        }
        
        if ($request->input('format') === 'csv') {
            return $this->exportToCsv($chamados, 'chamados');
        }
        
        return response()->json($resumo);
    }

    private function calcularTempoMedioResolucao($chamados)
    {
        $fechados = $chamados->filter(function($chamado) {
            return $chamado->status === 'fechado' && $chamado->fechado_em;
        });
        
        if ($fechados->isEmpty()) {
            return null;
        }
        
        $totalHoras = $fechados->sum(function($chamado) {
            return $chamado->created_at->diffInHours($chamado->fechado_em);
        });
        
        return round($totalHoras / $fechados->count(), 2);
    }

    private function exportToCsv($data, $filename)
    {
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Cabeçalhos
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()->toArray()), ';');
            }
            
            // Dados
            foreach ($data as $row) {
                fputcsv($file, $row->toArray(), ';');
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}.csv"
        ]);
    }
}