<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use ZealPHP\CLI\Traits\ForwardsToApp;

/**
 * LogsCommand
 *
 * zealphp logs                    → php app.php logs
 * zealphp logs --access --debug   → php app.php logs --access --debug
 */
#[AsCommand(
    name: 'logs',
    description: 'Tail ZealPHP server log files in real-time',
)]
final class LogsCommand extends BaseCommand
{
    use ForwardsToApp;

    protected function getSubCommand(): string { return 'logs'; }
    protected function getTimeout(): int       { return 0; } // tail -f runs indefinitely

    protected function configure(): void
    {
        $this->ignoreValidationErrors();
    }

    public function getHelp(): string
    {
        return implode(PHP_EOL, [
            '',
            '<fg=cyan;options=bold>  zealphp logs — Tail ZealPHP log files in real-time</>',
            '',
            '<fg=white;options=bold>  Usage:</>',
            '',
            '    <fg=green>zealphp logs</> <fg=gray>[options]</>',
            '',
            '<fg=white;options=bold>  Options:</>',
            '',
            '    <fg=yellow>--access</>       Tail the access log <fg=gray>(logs/access.log)</>',
            '    <fg=yellow>--error</>        Tail the error log  <fg=gray>(logs/error.log)</>',
            '    <fg=yellow>--debug</>        Tail the debug log  <fg=gray>(logs/debug.log)</>',
            '    <fg=yellow>-n, --lines</>    Number of existing lines to show first <fg=gray>(default: 50)</>',
            '',
            '    <fg=gray>  No filter flags → tails all three log files together.</>',
            '',
            '<fg=white;options=bold>  Examples:</>',
            '',
            '    <fg=green>zealphp logs</>',
            '    <fg=gray>  Tail all logs (access + error + debug)</>',
            '',
            '    <fg=green>zealphp logs --access</>',
            '    <fg=gray>  Tail access log only</>',
            '',
            '    <fg=green>zealphp logs --access --debug</>',
            '    <fg=gray>  Tail access + debug logs</>',
            '',
            '    <fg=green>zealphp logs -n 100</>',
            '    <fg=gray>  Show last 100 lines before following</>',
            '',
            '    Press <fg=yellow>Ctrl+C</> to stop tailing.',
            '',
        ]);
    }
}
