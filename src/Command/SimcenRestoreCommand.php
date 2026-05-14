<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Datasource\ConnectionManager;
use Cake\Filesystem\Folder;

class SimcenRestoreCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Restaura la base de datos desde una salva SQL o desde el SQL principal del proyecto.')
            ->addOption('file', [
                'help' => 'Ruta al archivo SQL a restaurar. Si se omite, usa la ultima salva disponible.',
            ])
            ->addOption('database', [
                'help' => 'Nombre de la base de datos destino. Usa la configuracion actual por defecto.',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $config = (array)ConnectionManager::getConfig('default');
        $database = (string)($args->getOption('database') ?: ($config['database'] ?? 'simcen'));
        $file = (string)$args->getOption('file');

        if ($file === '') {
            $file = $this->findLatestBackup();
        }

        if ($file === '' || !is_file($file)) {
            $io->err('<error>No existe la salva SQL indicada.</error>');
            return static::CODE_ERROR;
        }

        $sql = file_get_contents($file);
        if ($sql === false || trim($sql) === '') {
            $io->err('<error>No fue posible leer el archivo SQL de restauracion.</error>');
            return static::CODE_ERROR;
        }

        $connection = $this->openServerConnection($config);
        if (!$connection) {
            $io->err('<error>No fue posible conectar con MySQL usando la configuracion actual.</error>');
            return static::CODE_ERROR;
        }

        $databaseIdentifier = '`' . str_replace('`', '``', $database) . '`';
        $charset = (string)($config['encoding'] ?? 'utf8mb4');
        $connection->query("CREATE DATABASE IF NOT EXISTS {$databaseIdentifier} CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");
        $connection->select_db($database);
        $connection->set_charset($charset);

        $io->out('<info>Restaurando base de datos desde:</info> ' . $file);
        if (!$this->runSqlBatch($connection, $sql, $io)) {
            $connection->close();
            return static::CODE_ERROR;
        }

        $connection->close();
        $io->success('Restauracion completada correctamente.');

        return static::CODE_SUCCESS;
    }

    protected function findLatestBackup(): string
    {
        $folder = new Folder(ROOT . DS . 'salva', true, 0755);
        $files = array_values(array_filter(scandir($folder->pwd()), function ($item) use ($folder) {
            return !in_array($item, ['.', '..'], true) && is_file($folder->pwd() . DS . $item) && substr($item, -4) === '.sql';
        }));

        rsort($files);

        return isset($files[0]) ? $folder->pwd() . DS . $files[0] : '';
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
                $io->err('<error>Error durante la restauracion:</error> ' . $connection->error);
                return false;
            }
        } while ($connection->more_results() && $connection->next_result());

        return true;
    }
}
