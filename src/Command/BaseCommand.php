<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use ZealPHP\CLI\Traits\RunsProcess;

/**
 * BaseCommand
 *
 * Abstract base class for all ZealPHP CLI commands.
 * Provides shared output helpers and injects RunsProcess trait.
 */
abstract class BaseCommand extends Command
{
    use RunsProcess;

    protected function printHeader(OutputInterface $output): void
    {
        $output->writeln('');
        $output->writeln('<fg=cyan;options=bold> ______          _  ____  _   _ ____  </>');
        $output->writeln('<fg=cyan;options=bold>|__  / ___  __ _| ||  _ \| | | |  _ \ </>');
        $output->writeln('<fg=cyan;options=bold>  / / / _ \/ _` | || |_) | |_| | |_) |</>');
        $output->writeln('<fg=cyan;options=bold> / /_|  __/ (_| | ||  __/|  _  |  __/ </>');
        $output->writeln('<fg=cyan;options=bold>/____|\___|\__,_|_||_|   |_| |_|_|    </>');
        $output->writeln('');
        $output->writeln('<fg=gray>  ZealPHP CLI — v1.0.0</>');
        $output->writeln('');
    }

    protected function success(OutputInterface $output, string $message): void
    {
        $output->writeln("<fg=green;options=bold> ✔  $message</>");
    }

    protected function error(OutputInterface $output, string $message): void
    {
        $output->writeln("<fg=red;options=bold> ✖  $message</>");
    }

    protected function info(OutputInterface $output, string $message): void
    {
        $output->writeln("<fg=yellow> →  $message</>");
    }
}
