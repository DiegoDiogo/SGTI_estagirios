<?php

namespace App\Listeners\Chamado;

use App\Events\ChamadoCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendChamadoNotification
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
    public function handle(ChamadoCreated $event): void
    {
        //
    }
}
