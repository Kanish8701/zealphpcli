<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use ZealPHP\CLI\Traits\ForwardsToApp;

/**
 * RestartCommand
 *
 * zealphp restart            → php app.php restart
 * zealphp restart -p 9501    → php app.php restart -p 9501
 */
#[AsCommand(
    name: 'restart',
    description: 'Restart a running ZealPHP server instance',
)]
final class RestartCommand extends BaseCommand
{
    use ForwardsToApp;

    protected function getSubCommand(): string { return 'restart'; }
    protected function getTimeout(): int       { return 60; }

    protected function configure(): void
    {
        $this->ignoreValidationErrors();
    }

    public function getHelp(): string
    {
        return implode(PHP_EOL, [
            '',
            '<fg=cyan;options=bold>  zealphp restart — Restart a running ZealPHP server</>',
            '',
            '<fg=white;options=bold>  Usage:</>',
            '',
            '    <fg=green>zealphp restart</> <fg=gray>[options]</>',
            '',
            '<fg=white;options=bold>  Options:</>',
            '',
            '    <fg=yellow>-p, --port</>     Port of the server instance to restart <fg=gray>(default: 8080)</>',
            '    <fg=yellow>--dev</>           Re-start with hot-reload enabled',
            '',
            '<fg=white;options=bold>  Examples:</>',
            '',
            '    <fg=green>zealphp restart</>',
            '    <fg=gray>  Restart the server on port 8080</>',
            '',
            '    <fg=green>zealphp restart -p 9501</>',
            '    <fg=gray>  Restart the server on port 9501</>',
            '',
        ]);
    }
}
