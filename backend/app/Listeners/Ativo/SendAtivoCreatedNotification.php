<?php
// app/Listeners/Ativo/SendAtivoCreatedNotification.php

namespace App\Listeners\Ativo;

use App\Events\Ativo\AtivoCreated;
use App\Notifications\Ativo\AtivoCreatedNotification;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class SendAtivoCreatedNotification
{
    public function handle(AtivoCreated $event): void
    {
        // Notificar todos os admins
        $admins = User::where('perfil', 'admin')->get();
        
        Notification::send($admins, new SendAtivoCreatedNotification($event->ativo));
    }
}