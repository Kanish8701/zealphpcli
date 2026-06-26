<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Core;

use Symfony\Component\Console\Application as ConsoleApplication;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use ZealPHP\CLI\Command\ListCommand;
use ZealPHP\CLI\Command\LogsCommand;
use ZealPHP\CLI\Command\NewProjectCommand;
use ZealPHP\CLI\Command\RestartCommand;
use ZealPHP\CLI\Command\StartCommand;
use ZealPHP\CLI\Command\StatusCommand;
use ZealPHP\CLI\Command\StopCommand;

/**
 * ZealPHP CLI Application
 *
 * Bootstraps Symfony Console and registers all commands.
 *
 * Default command flow:
 *   zealphp              → ListCommand (styled output)
 *   zealphp --help       → ListCommand (styled output)
 *   zealphp start --help → StartCommand::getHelp()
 */
final class Application
{
    private const APP_NAME    = 'ZealPHP CLI';
    private const APP_VERSION = '1.0.0';

    private ConsoleApplication $console;

    public function __construct()
    {
        $this->console = new ConsoleApplication(self::APP_NAME, self::APP_VERSION);
        $this->registerCommands();
    }

    private function registerCommands(): void
    {
        $this->console->addCommands([
            new ListCommand(),        // zealphp           → styled command list
            new NewProjectCommand(),  // zealphp new
            new StartCommand(),       // zealphp start
            new StopCommand(),        // zealphp stop
            new RestartCommand(),     // zealphp restart
            new StatusCommand(),      // zealphp status
            new LogsCommand(),        // zealphp logs
        ]);
    }

    public function run(): int
    {
        return $this->console->run();
    }
}
