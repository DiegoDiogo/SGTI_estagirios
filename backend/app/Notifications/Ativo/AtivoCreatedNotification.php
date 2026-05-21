<?php
// app/Notifications/Ativo/AtivoCreatedNotification.php

namespace App\Notifications\Ativo;

use App\Models\Ativo;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class AtivoCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(private Ativo $ativo) {}

    /**
     * Canais de entrega
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Notificação por email
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Novo Ativo Cadastrado - SGTI')
            ->greeting("Olá {$notifiable->nome}!")
            ->line("Um novo ativo foi cadastrado no sistema:")
            ->line("**Marca:** {$this->ativo->marca}")
            ->line("**Modelo:** {$this->ativo->modelo}")
            ->line("**Número de Série:** {$this->ativo->numero_serie}")
            ->action('Ver Ativo', url("/ativos/{$this->ativo->id}"))
            ->line('Obrigado por utilizar o SGTI!');
    }

    /**
     * Notificação no banco de dados
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'tipo' => 'ativo_criado',
            'ativo_id' => $this->ativo->id,
            'marca' => $this->ativo->marca,
            'modelo' => $this->ativo->modelo,
            'message' => "Novo ativo cadastrado: {$this->ativo->marca} {$this->ativo->modelo}",
            'url' => "/ativos/{$this->ativo->id}"
        ];
    }

    /**
     * Notificação broadcast (para WebSockets)
     */
    public function toBroadcast(object $notifiable): array
    {
        return [
            'message' => "Novo ativo: {$this->ativo->marca} {$this->ativo->modelo}",
            'ativo_id' => $this->ativo->id
        ];
    }
}