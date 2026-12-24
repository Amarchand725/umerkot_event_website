<?php

namespace App\Providers;

use App\Services\CrmApiService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CrmApiService::class);
    }

    public function boot(CrmApiService $crm): void
    {
        View::composer('layouts.app', function ($view) use ($crm): void {
            $view->with('siteSettings', $crm->settings());
        });
    }
}
