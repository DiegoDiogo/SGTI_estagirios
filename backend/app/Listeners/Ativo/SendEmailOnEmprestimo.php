<?php

namespace App\Listeners\Ativo;

use App\Events\AtivoEmprestado;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendEmailOnEmprestimo
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AtivoEmprestado $event): void
    {
        //
    }
}
