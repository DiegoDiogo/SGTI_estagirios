<?php

namespace App\Policies;

use App\Models\Ativo;
use App\Models\User;

class AtivoPolicy
{
    /**
     * Admin pode tudo (before)
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->perfil === 'admin') {
            return true;
        }
        return null; // Deixa outras policies decidirem
    }

    /**
     * Verificar se pode visualizar
     */
    public function view(User $user, Ativo $ativo): bool
    {
        // Todos os usuários menos os solicitantes podem visualizar
        return in_array($user->perfil, ['admin', 'tecnico', 'estagiario']);
    }

    /**
     * Verificar se pode criar
     */
    public function create(User $user): bool
    {
        return in_array($user->perfil, ['admin', 'tecnico', 'estagiario']);
    }

    /**
     * Verificar se pode atualizar
     */
    public function update(User $user, Ativo $ativo): bool
    {
        return in_array($user->perfil, ['admin', 'tecnico']);
    }

    /**
     * Verificar se pode deletar
     */
    public function delete(User $user, Ativo $ativo): bool
    {
        // Apenas admin pode deletar
        return $user->perfil === 'admin';
    }

    /**
     * Verificar se pode restaurar (soft delete)
     */
    public function restore(User $user, Ativo $ativo): bool
    {
        return $user->perfil === 'admin';
    }

    /**
     * Verificar se pode emprestar
     */
    public function emprestar(User $user, Ativo $ativo): bool
    {
        // Se o ativo não está disponível, não pode emprestar
        if ($ativo->situacao !== 'disponivel') {
            return false;
        }

        return in_array($user->perfil, ['admin', 'tecnico', 'estagiario']);
    }

    /**
     * Verificar se pode devolver
     */
    public function devolver(User $user, Ativo $ativo): bool
    {
        // Só pode devolver se estiver emprestado
        if ($ativo->situacao !== 'emprestado') {
            return false;
        }

        return in_array($user->perfil, ['admin', 'tecnico', 'estagiario']);
    }
}
