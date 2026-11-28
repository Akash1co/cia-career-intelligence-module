<?php

namespace Cynaris\CareerIntelligence;

use Illuminate\Support\ServiceProvider;
use Cynaris\CareerIntelligence\Services\GroqCareerService;

class CareerIntelligenceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/cia-career.php', 'cia-career');

        $this->app->singleton(GroqCareerService::class, function () {
            return new GroqCareerService();
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'cia-career');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/cia-career.php' => config_path('cia-career.php'),
            ], 'cia-career-config');
        }
    }
}
