<?php

declare(strict_types=1);

namespace ZealPHP\CLI\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * NewProjectCommand
 *
 * zealphp new my-app    → composer create-project zealphp my-app
 */
#[AsCommand(
    name: 'new',
    description: 'Create a new ZealPHP project',
)]
final class NewProjectCommand extends BaseCommand
{
    protected function configure(): void
    {
        $this->addArgument(
            'name',
            InputArgument::REQUIRED,
            'The name of the new project directory'
        );
    }

    public function getHelp(): string
    {
        return implode(PHP_EOL, [
            '',
            '<fg=cyan;options=bold>  zealphp new — Scaffold a new ZealPHP project</>',
            '',
            '<fg=white;options=bold>  Usage:</>',
            '',
            '    <fg=green>zealphp new</> <fg=yellow><name></>',
            '',
            '<fg=white;options=bold>  Arguments:</>',
            '',
            '    <fg=yellow>name</>     The project directory name',
            '             <fg=gray>Allowed characters: letters, numbers, hyphens, underscores</>',
            '',
            '<fg=white;options=bold>  Examples:</>',
            '',
            '    <fg=green>zealphp new my-app</>',
            '    <fg=gray>  Creates a new ZealPHP project in ./my-app</>',
            '',
            '    <fg=green>zealphp new my-app</>',
            '    <fg=gray>  Then: cd my-app && zealphp start</>',
            '',
            '<fg=white;options=bold>  What it runs:</>',
            '',
            '    <fg=gray>composer create-project zealphp <name></>',
            '',
        ]);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->printHeader($output);

        /** @var string $name */
        $name = $input->getArgument('name');

        if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $name)) {
            $this->error($output, "Invalid project name: \"$name\"");
            $output->writeln('<fg=gray>  Use only letters, numbers, hyphens, and underscores.</>');
            $output->writeln('');
            return Command::FAILURE;
        }

        if (is_dir(getcwd() . '/' . $name)) {
            $this->error($output, "Directory already exists: $name");
            $output->writeln('');
            return Command::FAILURE;
        }

        $this->info($output, "Creating new ZealPHP project: <options=bold>$name</>");
        $output->writeln('');

        $exitCode = $this->runProcess(
            output: $output,
            cmd: ['composer', 'create-project', 'zealphp/project:^0.4.12', $name],
            cwd: getcwd(),
            tty: true,
            timeout: 300
        );

        $output->writeln('');

        if ($exitCode !== 0) {
            $this->error($output, 'Project creation failed.');
            return Command::FAILURE;
        }

        $this->success($output, "Project <options=bold>$name</> created successfully!");
        $output->writeln('');
        $output->writeln('<fg=gray>  Next steps:</>');
        $output->writeln("    <fg=green>cd $name</>");
        $output->writeln('    <fg=green>zealphp start</>');
        $output->writeln('');

        return Command::SUCCESS;
    }
}
