<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LogVisualizacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function __construct()
    {
        
    }

    // Listar usuários
    public function index(Request $request)
    {
        $query = User::query();
        
        if ($request->has('perfil')) {
            $query->where('perfil', $request->perfil);
        }
        
        if ($request->has('ativo')) {
            $query->where('ativo', $request->boolean('ativo'));
        }
        
        if ($request->has('busca')) {
            $query->where(function($q) use ($request) {
                $q->where('nome', 'like', "%{$request->busca}%")
                  ->orWhere('email', 'like', "%{$request->busca}%");
            });
        }
        
        $perPage = $request->input('per_page', 15);
        $usuarios = $query->paginate($perPage);
        
        return response()->json($usuarios);
    }

    // Mostrar usuário
    public function show($id)
    {
        $usuario = User::findOrFail($id);
        
        if (Auth::user()->perfil !== 'admin' && Auth::id() != $id) {
            return response()->json(['error' => 'Sem permissão'], 403);
        }
        
        LogVisualizacao::create([
            'usuario_id' => Auth::id(),
            'tipo_alvo' => 'usuario',
            'alvo_id' => $usuario->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json($usuario);
    }

    // Criar usuário (apenas admin)
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios',
            'senha' => 'required|string|min:8',
            'perfil' => 'required|in:admin,tecnico,estagiario,solicitante',
            'setor' => 'nullable|string|max:100',
            'telefone' => 'nullable|string|max:20',
        ]);
        
        $usuario = User::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'senha' => Hash::make($request->senha),
            'perfil' => $request->perfil,
            'setor' => $request->setor,
            'telefone' => $request->telefone,
            'ativo' => true
        ]);
        
        return response()->json($usuario, 201);
    }

    // Atualizar usuário
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        
        if (Auth::user()->perfil !== 'admin' && Auth::id() != $id) {
            return response()->json(['error' => 'Sem permissão'], 403);
        }
        
        $request->validate([
            'nome' => 'string|max:100',
            'email' => 'email|unique:usuarios,email,' . $id,
            'senha' => 'nullable|string|min:8',
            'perfil' => 'in:admin,tecnico,estagiario,solicitante',
            'setor' => 'nullable|string|max:100',
            'telefone' => 'nullable|string|max:20',
            'ativo' => 'boolean'
        ]);
        
        $data = $request->except('senha');
        
        if ($request->filled('senha')) {
            $data['senha'] = Hash::make($request->senha);
        }
        
        $usuario->update($data);
        
        return response()->json($usuario);
    }

    // Deletar usuário
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        
        if ($usuario->id === Auth::id()) {
            return response()->json(['error' => 'Não pode excluir o próprio usuário'], 400);
        }
        
        $usuario->delete();
        
        return response()->json(['message' => 'Usuário removido com sucesso']);
    }

    // Atualizar próprio perfil
    public function updateProfile(Request $request)
    {
        $usuario = Auth::user();
        
        $request->validate([
            'nome' => 'string|max:100',
            'telefone' => 'nullable|string|max:20',
            'senha' => 'nullable|string|min:8|confirmed',
        ]);
        
        $data = $request->only(['nome', 'telefone']);
        
        if ($request->filled('senha')) {
            $data['senha'] = Hash::make($request->senha);
        }
        
        $usuario->update($data);
        
        return response()->json($usuario);
    }
}