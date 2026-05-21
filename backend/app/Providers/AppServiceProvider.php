<?php

namespace App\Providers;

use App\Models\ativo;
use App\Observers\AtivoObserver;
use App\Repositories\AtivoRepository;
use App\Repositories\Contracts\AtivoRepositoryInterface;
use App\Services\AtivoService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AtivoService::class, AtivoService::class);
        $this->app->bind(AtivoRepositoryInterface::class, AtivoRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ativo::observe(AtivoObserver::class);
    }
}
