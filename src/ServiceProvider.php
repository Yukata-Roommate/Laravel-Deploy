<?php

namespace YukataRm\Laravel\Deploy;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

use YukataRm\Laravel\Deploy\Commands\DeployCommand;
use YukataRm\Laravel\Deploy\Commands\PrepareDeployCommand;

/**
 * Deploy Service Provider
 *
 * @package YukataRm\Laravel\Deploy
 */
class ServiceProvider extends BaseServiceProvider
{
    /*----------------------------------------*
     * Boot
     *----------------------------------------*/

    /**
     * boot
     *
     * @return void
     */
    public function boot(): void
    {
        $this->bootCommands();
    }

    /**
     * boot commands
     *
     * @return void
     */
    protected function bootCommands(): void
    {
        if (!$this->app->runningInConsole()) return;

        $this->commands([
            DeployCommand::class,
            PrepareDeployCommand::class,
        ]);
    }
}
