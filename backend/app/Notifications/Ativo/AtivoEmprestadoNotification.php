<?php
// app/Notifications/Ativo/AtivoEmprestadoNotification.php

namespace App\Notifications\Ativo;

use App\Models\Ativo;
use App\Models\User;
use App\Models\Emprestimo;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AtivoEmprestadoNotification extends Notification
{
    public function __construct(
        private Ativo $ativo,
        private User $usuario,
        private Emprestimo $emprestimo
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        if ($notifiable->id === $this->usuario->id) {
            // Email para quem pegou emprestado
            return (new MailMessage)
                ->subject('Ativo Emprestado - SGTI')
                ->line("Você pegou emprestado o ativo:")
                ->line("**{$this->ativo->marca} {$this->ativo->modelo}**")
                ->line("**Número de Série:** {$this->ativo->numero_serie}")
                ->line('**Data de Devolução Prevista:** ' .($this->emprestimo->data_prevista_devolucao?->format('d/m/Y') ?? 'Não definida'))
                ->action('Ver Detalhes', url("/ativos/{$this->ativo->id}"))
                ->line('Lembre-se de devolver no prazo!');
        }

        // Email para admin/técnico
        return (new MailMessage)
            ->subject('Ativo Emprestado - SGTI')
            ->line("O ativo {$this->ativo->marca} {$this->ativo->modelo} foi emprestado para {$this->usuario->nome}");
    }
}
