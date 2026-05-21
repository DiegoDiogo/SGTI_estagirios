<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chamado;
use App\Models\InteracaoChamado;
use App\Models\LogVisualizacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChamadoController extends Controller
{
    public function __construct()
    {
       
    }

    // Listar chamados
    public function index(Request $request)
    {
        $query = Chamado::with('solicitante', 'responsavel');
        
        if (Auth::user()->perfil === 'solicitante') {
            $query->where('solicitante_id', Auth::id());
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('prioridade')) {
            $query->where('prioridade', $request->prioridade);
        }
        
        if ($request->has('tecnico_id')) {
            $query->where('responsavel_id', $request->tecnico_id);
        }
        
        $perPage = $request->get('per_page', 15);
        $chamados = $query->orderBy('created_at', 'desc')->paginate($perPage);
        
        return response()->json($chamados);
    }

    // Mostrar chamado específico
    public function show($id)
    {
        $chamado = Chamado::with('solicitante', 'responsavel', 'interacoes.usuario', 'documentos')
            ->findOrFail($id);
        
        // Registrar visualização
        LogVisualizacao::create([
            'usuario_id' => Auth::id(),
            'tipo_alvo' => 'chamado',
            'alvo_id' => $chamado->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json($chamado);
    }

    // Criar chamado
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descricao' => 'required|string',
            'prioridade' => 'in:baixa,media,alta,urgente',
            'categoria' => 'nullable|string|max:50',
        ]);
        
        $chamado = Chamado::create([
            'solicitante_id' => Auth::id(),
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prioridade' => $request->prioridade ?? 'media',
            'categoria' => $request->categoria,
            'status' => 'aberto'
        ]);
        
        // Adicionar interação inicial
        InteracaoChamado::create([
            'chamado_id' => $chamado->id,
            'usuario_id' => Auth::id(),
            'mensagem' => "Chamado aberto por " . Auth::user()->nome,
            'tipo' => 'atualizacao_status'
        ]);
        
        return response()->json($chamado, 201);
    }

    // Atualizar chamado (adicionar interação/atualizar status)
    public function update(Request $request, $id)
    {
        $chamado = Chamado::findOrFail($id);
        
        $request->validate([
            'status' => 'in:aberto,em_andamento,resolvido,fechado',
            'responsavel_id' => 'nullable|exists:usuarios,id',
            'resolucao' => 'required_if:status,resolvido,fechado|nullable|string',
            'mensagem' => 'nullable|string'
        ]);
        
        $oldStatus = $chamado->status;
        
        // Atualizar campos
        if ($request->has('status')) {
            $chamado->status = $request->status;
            
            if ($request->status === 'fechado') {
                $chamado->fechado_por = Auth::id();
                $chamado->fechado_em = now();
            }
        }
        
        if ($request->has('responsavel_id')) {
            $chamado->responsavel_id = $request->responsavel_id;
        }
        
        if ($request->has('resolucao')) {
            $chamado->resolucao = $request->resolucao;
        }
        
        $chamado->save();
        
        // Registrar interação
        if ($request->filled('mensagem') || $oldStatus !== $chamado->status) {
            $tipo = ($oldStatus !== $chamado->status) ? 'atualizacao_status' : 'comentario';
            $mensagem = $request->mensagem ?? "Status alterado de {$oldStatus} para {$chamado->status}";
            
            InteracaoChamado::create([
                'chamado_id' => $chamado->id,
                'usuario_id' => Auth::id(),
                'mensagem' => $mensagem,
                'tipo' => $tipo
            ]);
        }
        
        return response()->json($chamado);
    }

    // Atribuir técnico ao chamado
    public function atribuir(Request $request, $id)
    {
        $this->authorize('atribuir', Chamado::class);
        
        $request->validate([
            'tecnico_id' => 'required|exists:usuarios,id'
        ]);
        
        $chamado = Chamado::findOrFail($id);
        $chamado->responsavel_id = $request->tecnico_id;
        $chamado->save();
        
        InteracaoChamado::create([
            'chamado_id' => $chamado->id,
            'usuario_id' => Auth::id(),
            'mensagem' => "Chamado atribuído ao técnico ID {$request->tecnico_id}",
            'tipo' => 'atribuicao'
        ]);
        
        return response()->json($chamado);
    }
}