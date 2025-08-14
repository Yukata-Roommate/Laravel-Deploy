<?php

namespace YukataRm\Laravel\Deploy\Commands;

use YukataRm\Laravel\Command\ManageShellCommand;

/**
 * Deploy Prepare Command
 *
 * @package YukataRm\Laravel\Deploy\Optimize
 */
class PrepareDeployCommand extends ManageShellCommand
{
    /**
     * command signature
     *
     * @var string
     */
    protected $signature = "deploy:prepare";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Prepare for deploy laravel application";

    /*----------------------------------------*
     * Parameter
     *----------------------------------------*/

    /**
     * set parameter
     *
     * @return void
     */
    protected function setParameter(): void {}

    /*----------------------------------------*
     * Process
     *----------------------------------------*/

    /**
     * run command process
     *
     * @return array<mixed>
     */
    protected function process(): array
    {
        $this->runComposer();
        $this->runNpm();

        return [];
    }

    /**
     * run composer command
     *
     * @return void
     */
    protected function runComposer(): void
    {
        $this->composerUpdate();

        $this->composerDumpAutoload();
    }

    /**
     * run npm command
     *
     * @return void
     */
    protected function runNpm(): void
    {
        $this->runShellCommandWithoutTimeout("Npx [package update]", "npx -p npm-check-updates  -c \"ncu -u\"");

        $this->npmInstall();

        $this->npmAuditFix();

        $this->npmRun("build");
    }
}
