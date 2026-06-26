<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use ZealPHP\CLI\Traits\ForwardsToApp;

/**
 * StopCommand
 *
 * zealphp stop           → php app.php stop
 * zealphp stop -p 9501   → php app.php stop -p 9501
 */
#[AsCommand(
    name: 'stop',
    description: 'Stop a running ZealPHP server instance',
)]
final class StopCommand extends BaseCommand
{
    use ForwardsToApp;

    protected function getSubCommand(): string { return 'stop'; }
    protected function getTimeout(): int       { return 60; }

    protected function configure(): void
    {
        $this->ignoreValidationErrors();
    }

    public function getHelp(): string
    {
        return implode(PHP_EOL, [
            '',
            '<fg=cyan;options=bold>  zealphp stop — Stop a running ZealPHP server</>',
            '',
            '<fg=white;options=bold>  Usage:</>',
            '',
            '    <fg=green>zealphp stop</> <fg=gray>[options]</>',
            '',
            '<fg=white;options=bold>  Options:</>',
            '',
            '    <fg=yellow>-p, --port</>     Port of the server instance to stop <fg=gray>(default: 8080)</>',
            '',
            '<fg=white;options=bold>  Examples:</>',
            '',
            '    <fg=green>zealphp stop</>',
            '    <fg=gray>  Stop the server running on port 8080</>',
            '',
            '    <fg=green>zealphp stop -p 9501</>',
            '    <fg=gray>  Stop the server running on port 9501</>',
            '',
        ]);
    }
}
