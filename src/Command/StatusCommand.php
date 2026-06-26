<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use ZealPHP\CLI\Traits\ForwardsToApp;

/**
 * StatusCommand
 *
 * zealphp status            → php app.php status
 * zealphp status -p 9501    → php app.php status -p 9501
 */
#[AsCommand(
    name: 'status',
    description: 'Check whether a ZealPHP server instance is running',
)]
final class StatusCommand extends BaseCommand
{
    use ForwardsToApp;

    protected function getSubCommand(): string { return 'status'; }
    protected function getTimeout(): int       { return 30; }

    protected function configure(): void
    {
        $this->ignoreValidationErrors();
    }

    public function getHelp(): string
    {
        return implode(PHP_EOL, [
            '',
            '<fg=cyan;options=bold>  zealphp status — Check if a ZealPHP server is running</>',
            '',
            '<fg=white;options=bold>  Usage:</>',
            '',
            '    <fg=green>zealphp status</> <fg=gray>[options]</>',
            '',
            '<fg=white;options=bold>  Options:</>',
            '',
            '    <fg=yellow>-p, --port</>     Port of the server instance to check <fg=gray>(default: 8080)</>',
            '',
            '<fg=white;options=bold>  Examples:</>',
            '',
            '    <fg=green>zealphp status</>',
            '    <fg=gray>  Check if the server on port 8080 is running</>',
            '',
            '    <fg=green>zealphp status -p 9501</>',
            '    <fg=gray>  Check if the server on port 9501 is running</>',
            '',
            '<fg=white;options=bold>  Output:</>',
            '',
            '    <fg=green>● RUNNING</>    Server is active',
            '    <fg=red>○ STOPPED</>    No server found on that port',
            '',
        ]);
    }
}
