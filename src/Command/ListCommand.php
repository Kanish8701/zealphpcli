<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * ListCommand
 *
 * Replaces Symfony's default `list` output.
 * Shown when user runs `zealphp` with no sub-command.
 */
#[AsCommand(
    name: 'list',
    description: 'List all available ZealPHP commands',
)]
final class ListCommand extends BaseCommand
{
    protected function configure(): void
    {
        $this->ignoreValidationErrors();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->printHeader($output);

        // ── Zealphp ─────────────────────────────────────────────────────

        $output->writeln('<fg=white;options=bold>  Zealphp:</>');
        $output->writeln('');
         $output->writeln('<fg=yellow;options=bold>  Official Documentation: </><fg=gray>https://php.zeal.ninja/</>');
        $output->writeln('');

        // ── Usage ─────────────────────────────────────────────────────
        $output->writeln('<fg=white;options=bold>  Usage:</>');
        $output->writeln('');
        $output->writeln('    <fg=green>zealphp</> <fg=yellow>[command]</> <fg=gray>[options]</>');
        $output->writeln('');

        // ── Project ───────────────────────────────────────────────────
        $output->writeln('<fg=white;options=bold>  Project:</>');
        $output->writeln('');
        $this->printCommand($output,
            'new <fg=yellow><name></>',
            'Scaffold a new ZealPHP project',
            'zealphp new my-app'
        );
        $output->writeln('');

        // ── Server ────────────────────────────────────────────────────
        $output->writeln('<fg=white;options=bold>  Server:</>');
        $output->writeln('');
        $this->printCommand($output,
            'start',
            'Start the server  <fg=gray>(default port 8080, foreground)</>',
            'zealphp start'
        );
        $this->printCommand($output,
            'start <fg=gray>--dev</>',
            'Start with route hot-reload enabled',
            'zealphp start --dev'
        );
        $this->printCommand($output,
            'start <fg=gray>-p 9501 -d</>',
            'Start daemonized on a custom port',
            'zealphp start -p 9501 -d'
        );
        $output->writeln('');
        $this->printCommand($output,
            'stop',
            'Stop the server on default port',
            'zealphp stop'
        );
        $this->printCommand($output,
            'stop <fg=gray>-p 9501</>',
            'Stop a specific port instance',
            'zealphp stop -p 9501'
        );
        $output->writeln('');
        $this->printCommand($output,
            'restart',
            'Restart the server on default port',
            'zealphp restart'
        );
        $this->printCommand($output,
            'restart <fg=gray>-p 9501</>',
            'Restart a specific port instance',
            'zealphp restart -p 9501'
        );
        $output->writeln('');
        $this->printCommand($output,
            'status',
            'Check if the default server is running',
            'zealphp status'
        );
        $this->printCommand($output,
            'status <fg=gray>-p 9501</>',
            'Check a specific port instance',
            'zealphp status -p 9501'
        );
        $output->writeln('');

        // ── Logs ──────────────────────────────────────────────────────
        $output->writeln('<fg=white;options=bold>  Logs:</>');
        $output->writeln('');
        $this->printCommand($output,
            'logs',
            'Tail all log files in real-time',
            'zealphp logs'
        );
        $this->printCommand($output,
            'logs <fg=gray>--access --debug</>',
            'Tail specific log files',
            'zealphp logs --access --debug'
        );
        $output->writeln('');

        // ── Help tip ──────────────────────────────────────────────────
        $output->writeln('  <fg=gray>Run</> <fg=green>zealphp <command> --help</> <fg=gray>for detailed usage of any command.</>');
        $output->writeln('');

        return Command::SUCCESS;
    }

    /**
     * Print a single styled command row.
     *
     * @param string $cmd         The command + options fragment
     * @param string $description Short description
     * @param string $example     Example usage shown on the right
     */
    private function printCommand(
        OutputInterface $output,
        string $cmd,
        string $description,
        string $example
    ): void {
        $output->writeln(
            "    <fg=green>zealphp</> $cmd"
        );
        $output->writeln(
            "    <fg=gray>  $description</>"
        );
    }
}
