<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use ZealPHP\CLI\Traits\ForwardsToApp;

/**
 * StartCommand
 *
 * zealphp start                    → php app.php start
 * zealphp start --dev              → php app.php start --dev
 * zealphp start -p 9501 -d         → php app.php start -p 9501 -d
 * zealphp start -p 9501 -d --dev   → php app.php start -p 9501 -d --dev
 */
#[AsCommand(
    name: 'start',
    description: 'Start the ZealPHP application server',
)]
final class StartCommand extends BaseCommand
{
    use ForwardsToApp;

    protected function getSubCommand(): string { return 'start'; }
    protected function getTimeout(): int       { return 0; } // runs indefinitely

    protected function configure(): void
    {
        $this->ignoreValidationErrors();
    }

    public function getHelp(): string
    {
        return implode(PHP_EOL, [
            '',
            '<fg=cyan;options=bold>  zealphp start — Start the ZealPHP application server</>',
            '',
            '<fg=white;options=bold>  Usage:</>',
            '',
            '    <fg=green>zealphp start</> <fg=gray>[options]</>',
            '',
            '<fg=white;options=bold>  Options:</>',
            '',
            '    <fg=yellow>--dev</>              Enable route hot-reload (development mode)',
            '    <fg=yellow>-p, --port</>         Port to run the server on <fg=gray>(default: 8080)</>',
            '    <fg=yellow>-d, --daemon</>        Run in background (daemonized)',
            '',
            '<fg=white;options=bold>  Examples:</>',
            '',
            '    <fg=green>zealphp start</>',
            '    <fg=gray>  Start on port 8080 in foreground</>',
            '',
            '    <fg=green>zealphp start --dev</>',
            '    <fg=gray>  Start with route hot-reload enabled</>',
            '',
            '    <fg=green>zealphp start -p 9501 -d</>',
            '    <fg=gray>  Start daemonized on port 9501</>',
            '',
            '    <fg=green>zealphp start -p 9501 -d --dev</>',
            '    <fg=gray>  Start daemonized + hot-reload on port 9501</>',
            '',
        ]);
    }
}
