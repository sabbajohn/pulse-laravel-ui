<?php

namespace Sabbajohn\PulseLaravelUi;

use Illuminate\Support\ServiceProvider;
use Sabbajohn\PulseLaravelUi\Commands\PulseUiInstallCommand;

class PulseUiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/pulse-ui.php', 'pulse-ui');
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->commands([
                PulseUiInstallCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/pulse-ui.php' => config_path('pulse-ui.php'),
            ], 'pulse-ui-config');

            $this->publishes([
                __DIR__.'/../resources/stubs/resources/js/pages/PulseUi' => resource_path('js/pages/PulseUi'),
                __DIR__.'/../resources/stubs/resources/js/components/pulse-ui' => resource_path('js/components/pulse-ui'),
            ], 'pulse-ui-stubs');

            $this->publishes([
                __DIR__.'/../publishable/assets' => public_path('vendor/pulse-laravel-ui'),
            ], 'pulse-ui-assets');
        }
    }
}
