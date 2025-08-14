<?php

namespace YukataRm\Laravel\Deploy\Commands;

use YukataRm\Laravel\Command\ManageShellCommand;

/**
 * Deploy Command
 *
 * @package YukataRm\Laravel\Deploy\Commands
 */
class DeployCommand extends ManageShellCommand
{
    /**
     * command signature
     *
     * @var string
     */
    protected $signature = "deploy {--remote=} {--branch=} {--release} {--checkout=}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Deploy laravel application";

    /*----------------------------------------*
     * Parameter
     *----------------------------------------*/

    /**
     * git pull remote
     *
     * @var string
     */
    protected string $remote;

    /**
     * git pull branch
     *
     * @var string
     */
    protected string $branch;

    /**
     * git checkout release branch
     *
     * @var bool
     */
    protected bool $release;

    /**
     * git checkout branch
     *
     * @var string|null
     */
    protected string|null $checkout;

    /**
     * git actual checkout branch
     *
     * @var string|null
     */
    protected string|null $checkoutBranch;

    /**
     * set parameter
     *
     * @return void
     */
    protected function setParameter(): void
    {
        $this->remote   = $this->option("remote") ?? "origin";
        $this->branch   = $this->option("branch") ?? "master";
        $this->release  = $this->option("release") ?? false;
        $this->checkout = $this->option("checkout");

        $this->checkoutBranch = $this->getCheckoutBranch();
    }

    /**
     * get checkout branch
     *
     * @return string|null
     */
    protected function getCheckoutBranch(): string|null
    {
        if ($this->checkout) return $this->checkout;

        if ($this->release) return sprintf("release/%s", date("Ymd"));

        return null;
    }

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
        $this->runGit();
        $this->runComposer();
        $this->runNpm();
        $this->runArtisan();

        return ["branch" => $this->branch, "remote" => $this->remote, "checkout" => $this->checkoutBranch];
    }

    /**
     * run git command
     *
     * @return void
     */
    protected function runGit(): void
    {
        if ($this->checkoutBranch) $this->gitCheckout($this->branch);

        $this->gitPull($this->remote, $this->branch);

        if ($this->checkoutBranch) {
            if ($this->gitBranchExists($this->checkoutBranch)) {
                $this->gitCheckout($this->checkoutBranch);
                $this->gitRebase($this->branch);
            } else {
                $this->gitCheckoutNew($this->checkoutBranch);
            }
        }
    }

    /**
     * run composer command
     *
     * @return void
     */
    protected function runComposer(): void
    {
        $this->composerInstall(["--no-dev", "--optimize-autoloader"]);

        $this->composerDumpAutoload();
    }

    /**
     * run npm command
     *
     * @return void
     */
    protected function runNpm(): void
    {
        $this->npmInstall(true);

        $this->npmRun("build");
    }

    /**
     * run artisan command
     *
     * @return void
     */
    protected function runArtisan(): void
    {
        $this->artisanOptimizeClear();

        $this->artisanOptimize();

        $this->artisanMigrate(true);
    }
}
