<?php

namespace Sabbajohn\PulseLaravelUi\Commands;

use Illuminate\Console\Command;

class PulseUiInstallCommand extends Command
{
    protected $signature = 'pulse-ui:install {--force : Overwrite published files}';

    protected $description = 'Publish the Pulse Inertia/Vue UI stubs, config and assets.';

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $this->call('vendor:publish', [
            '--tag' => 'pulse-ui-config',
            '--force' => $force,
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'pulse-ui-stubs',
            '--force' => $force,
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'pulse-ui-assets',
            '--force' => $force,
        ]);

        $this->components->info('Pulse Laravel UI installed.');
        $this->line('Pages published to resources/js/pages/PulseUi and components to resources/js/components/pulse-ui.');

        return self::SUCCESS;
    }
}
