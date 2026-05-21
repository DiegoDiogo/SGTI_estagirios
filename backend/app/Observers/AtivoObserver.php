<?php

namespace App\Observers;

use App\Models\Ativo;

class AtivoObserver
{
    /**
     * Handle the Ativo "created" event.
     */
    public function created(Ativo $ativo): void
    {
        //
    }

    /**
     * Handle the Ativo "updated" event.
     */
    public function updated(Ativo $ativo): void
    {
        //
    }

    /**
     * Handle the Ativo "deleted" event.
     */
    public function deleted(Ativo $ativo): void
    {
        //
    }

    /**
     * Handle the Ativo "restored" event.
     */
    public function restored(Ativo $ativo): void
    {
        //
    }

    /**
     * Handle the Ativo "force deleted" event.
     */
    public function forceDeleted(Ativo $ativo): void
    {
        //
    }
}
