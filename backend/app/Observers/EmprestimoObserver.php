<?php

namespace App\Observers;

use App\Models\Emprestimo;

class EmprestimoObserver
{
    /**
     * Handle the Emprestimo "created" event.
     */
    public function created(Emprestimo $emprestimo): void
    {
        //
    }

    /**
     * Handle the Emprestimo "updated" event.
     */
    public function updated(Emprestimo $emprestimo): void
    {
        //
    }

    /**
     * Handle the Emprestimo "deleted" event.
     */
    public function deleted(Emprestimo $emprestimo): void
    {
        //
    }

    /**
     * Handle the Emprestimo "restored" event.
     */
    public function restored(Emprestimo $emprestimo): void
    {
        //
    }

    /**
     * Handle the Emprestimo "force deleted" event.
     */
    public function forceDeleted(Emprestimo $emprestimo): void
    {
        //
    }
}
