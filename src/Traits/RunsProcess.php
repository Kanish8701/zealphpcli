<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Traits;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

/**
 * RunsProcess Trait
 *
 * Shared process executor used by every command.
 * Streams stdout/stderr in real-time via symfony/process.
 */
trait RunsProcess
{
    /**
     * Execute a system command and stream output live.
     *
     * @param array<string> $cmd
     */
    protected function runProcess(
        OutputInterface $output,
        array $cmd,
        ?string $cwd = null,
        bool $tty = false,
        int $timeout = 300
    ): int {
        $process = new Process($cmd, $cwd, timeout: $timeout);

        if ($tty && Process::isTtySupported()) {
            $process->setTty(true);
        }

        $process->start();

        foreach ($process as $type => $data) {
            if ($type === Process::OUT) {
                $output->write($data);
            } else {
                $output->write("<comment>$data</comment>");
            }
        }

        return $process->getExitCode() ?? 1;
    }
}
