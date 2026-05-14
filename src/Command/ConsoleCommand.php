<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Log\Log;
use Psy\Shell as PsyShell;

class ConsoleCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser->setDescription(
            'REPL interactivo para consultar modelos y servicios del proyecto. Requiere psy/psysh.'
        );
    }

    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        if (!class_exists(PsyShell::class)) {
            $io->err('<error>Unable to load Psy\Shell.</error>');
            $io->err('Install psy/psysh in dev dependencies before using this command.');

            return static::CODE_ERROR;
        }

        $io->out("You can exit with <info>`CTRL-C`</info> or <info>`exit`</info>");
        $io->out('');

        Log::drop('debug');
        Log::drop('error');
        restore_error_handler();
        restore_exception_handler();

        (new PsyShell())->run();

        return static::CODE_SUCCESS;
    }
}
