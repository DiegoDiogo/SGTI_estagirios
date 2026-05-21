<?php

namespace App\Listeners\Ativo;

use App\Events\Ativo\AtivoCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogAtivoActivity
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
    public function handle(AtivoCreated $event): void
    {
        //
    }
}
