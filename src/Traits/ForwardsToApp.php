<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Traits;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * ForwardsToApp Trait
 *
 * Shared execute() logic for all commands that passthrough
 * arguments directly to `php app.php`.
 *
 * Used by: StartCommand, StopCommand, RestartCommand,
 *          StatusCommand, LogsCommand
 *
 * Each command only needs to define:
 *   - getSubCommand() → the sub-command name passed to app.php
 *   - getTimeout()    → process timeout in seconds (0 = infinite)
 */
trait ForwardsToApp
{
    /**
     * The sub-command forwarded to php app.php.
     * e.g. 'start', 'stop', 'restart', 'status', 'logs'
     */
    abstract protected function getSubCommand(): string;

    /**
     * Process timeout in seconds. Override per command.
     * 0 = no timeout (for long-running processes like start/logs)
     */
    protected function getTimeout(): int
    {
        return 60;
    }

    /**
     * Shared execute logic — validates app.php, builds the
     * command array, and forwards everything to runProcess().
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {

        $projectRoot = getcwd();
        $entryPoint  = $projectRoot . '/app.php';
        $fileEntryPoint = 'app.php';

        // Validate app.php exists in the current directory
        if (!file_exists($entryPoint)) {
            $this->error($output, "app.php not found in: $projectRoot");
            $output->writeln('<fg=gray>  Run this command from inside a ZealPHP project.</>');
            $output->writeln('');
            return Command::FAILURE;
        }

        // Skip 'zealphp' (argv[0]) and the sub-command (argv[1])
        // Forward everything else as-is to app.php
        // e.g. zealphp start -p 9501 -d → php app.php start -p 9501 -d
        $rawArgs = array_slice($_SERVER['argv'], 2);
        $cmd     = ['php', $fileEntryPoint, $this->getSubCommand(), ...$rawArgs];

        // $this->info($output, 'Forwarding to: ' . implode(' ', $cmd));
        // $output->writeln('');

        $exitCode = $this->runProcess(
            output: $output,
            cmd: $cmd,
            cwd: $projectRoot,
            tty: true,
            timeout: $this->getTimeout()
        );

        return $exitCode === 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
