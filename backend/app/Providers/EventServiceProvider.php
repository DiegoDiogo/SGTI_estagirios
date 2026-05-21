<?php

namespace App\Providers;

use App\Events\Ativo\AtivoCreated;
use App\Events\Ativo\AtivoEmprestado;
use App\Listeners\Ativo\LogAtivoActivity;
use App\Listeners\Ativo\SendAtivoCreatedNotification;
use App\Listeners\Ativo\SendEmailOnEmprestimo;
use App\Listeners\Ativo\UpdateInventoryStats;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        AtivoCreated::class => [
            SendAtivoCreatedNotification::class,
            LogAtivoActivity::class,
        ],
        AtivoEmprestado::class => [
            UpdateInventoryStats::class,
            SendEmailOnEmprestimo::class,
        ],
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
