<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Datasource\ConnectionManager;
use Cake\Filesystem\Folder;

class SimcenSetupCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Crea o reinicializa la base de datos de SIMCEN 2.0 e importa el SQL principal.')
            ->addOption('source', [
                'help' => 'Ruta al archivo SQL a importar.',
                'default' => ROOT . DS . 'src' . DS . 'simcen.sql',
            ])
            ->addOption('database', [
                'help' => 'Nombre de la base de datos destino. Usa la configuracion actual por defecto.',
            ])
            ->addOption('fresh', [
                'boolean' => true,
                'help' => 'Elimina y recrea la base de datos antes de importar.',
                'default' => false,
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $source = (string)$args->getOption('source');
        if (!is_file($source)) {
            $io->err('<error>No existe el archivo SQL indicado.</error>');
            $io->err($source);
            return static::CODE_ERROR;
        }

        $config = (array)ConnectionManager::getConfig('default');
        $database = (string)($args->getOption('database') ?: ($config['database'] ?? 'simcen'));

        $connection = $this->openServerConnection($config);
        if (!$connection) {
            $io->err('<error>No fue posible conectar con MySQL usando la configuracion actual.</error>');
            return static::CODE_ERROR;
        }

        $databaseIdentifier = '`' . str_replace('`', '``', $database) . '`';
        $io->out('<info>Preparando base de datos:</info> ' . $database);

        if ((bool)$args->getOption('fresh')) {
            $connection->query("DROP DATABASE IF EXISTS {$databaseIdentifier}");
        }

        $charset = (string)($config['encoding'] ?? 'utf8mb4');
        $connection->query("CREATE DATABASE IF NOT EXISTS {$databaseIdentifier} CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");
        $connection->select_db($database);
        $connection->set_charset($charset);

        $sql = file_get_contents($source);
        if ($sql === false || trim($sql) === '') {
            $io->err('<error>El archivo SQL esta vacio o no pudo leerse.</error>');
            $connection->close();
            return static::CODE_ERROR;
        }

        if (!$this->runSqlBatch($connection, $sql, $io)) {
            $connection->close();
            return static::CODE_ERROR;
        }

        $this->ensureBackupFolder();
        $this->writeTestSchemaSnapshot($sql);
        $connection->close();

        $io->success('Base de datos preparada correctamente.');
        $io->out('Puede iniciar el sistema y autenticarse desde la ruta principal del proyecto.');

        return static::CODE_SUCCESS;
    }

    protected function openServerConnection(array $config): ?\mysqli
    {
        if (!extension_loaded('mysqli')) {
            return null;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $connection = mysqli_init();
        if ($connection === false) {
            return null;
        }

        $connected = @$connection->real_connect(
            (string)($config['host'] ?? '127.0.0.1'),
            (string)($config['username'] ?? 'root'),
            (string)($config['password'] ?? ''),
            null,
            isset($config['port']) ? (int)$config['port'] : 3306,
            isset($config['unix_socket']) ? (string)$config['unix_socket'] : null
        );

        return $connected ? $connection : null;
    }

    protected function runSqlBatch(\mysqli $connection, string $sql, ConsoleIo $io): bool
    {
        if (!$connection->multi_query($sql)) {
            $io->err('<error>Error importando SQL:</error> ' . $connection->error);
            return false;
        }

        do {
            if ($result = $connection->store_result()) {
                $result->free();
            }

            if ($connection->errno) {
                $io->err('<error>Error durante la importacion:</error> ' . $connection->error);
                return false;
            }
        } while ($connection->more_results() && $connection->next_result());

        return true;
    }

    protected function ensureBackupFolder(): void
    {
        new Folder(ROOT . DS . 'salva', true, 0755);
    }

    protected function writeTestSchemaSnapshot(string $sql): void
    {
        $tmpFolder = new Folder(ROOT . DS . 'tmp', true, 0755);
        file_put_contents($tmpFolder->pwd() . DS . 'simcen-schema.sql', $sql);
    }
}
