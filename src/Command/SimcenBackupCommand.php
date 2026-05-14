<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Datasource\ConnectionManager;
use Cake\Filesystem\Folder;

class SimcenBackupCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Genera una salva SQL completa de la base de datos activa de SIMCEN 2.0.')
            ->addOption('output', [
                'help' => 'Ruta completa del archivo de salida. Si se omite, guarda en /salva.',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $connection = ConnectionManager::get('default');
        $config = (array)ConnectionManager::getConfig('default');
        $database = (string)($config['database'] ?? 'simcen');

        $backupFolder = new Folder(ROOT . DS . 'salva', true, 0755);
        $output = (string)$args->getOption('output');
        if ($output === '') {
            $output = $backupFolder->pwd() . DS . 'sqldump-' . $database . '-' . date('Ymd-His') . '.sql';
        }

        $sql = $this->generateBackup($connection, $database);
        if (file_put_contents($output, $sql) === false) {
            $io->err('<error>No fue posible guardar la salva SQL.</error>');
            return static::CODE_ERROR;
        }

        $io->success('Salva generada correctamente.');
        $io->out($output);

        return static::CODE_SUCCESS;
    }

    protected function generateBackup($connection, string $database): string
    {
        $output = [];
        $driver = $connection->getDriver();
        $output[] = '-- Salva generada por SIMCEN 2.0';
        $output[] = '-- Base de datos: ' . $database;
        $output[] = 'SET FOREIGN_KEY_CHECKS=0;';
        $output[] = '';

        $tables = $connection->execute('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')->fetchAll('num');
        foreach ($tables as $tableRow) {
            $table = $tableRow[0];
            $createRow = $connection->execute('SHOW CREATE TABLE `' . $table . '`')->fetchAll('assoc');
            $createSql = array_values($createRow[0])[1];

            $output[] = 'DROP TABLE IF EXISTS `' . $table . '`;';
            $output[] = $createSql . ';';

            $rows = $connection->execute('SELECT * FROM `' . $table . '`')->fetchAll('assoc');
            foreach ($rows as $row) {
                $values = [];
                foreach ($row as $value) {
                    $values[] = $value === null ? 'NULL' : $driver->quote((string)$value);
                }
                $output[] = 'INSERT INTO `' . $table . '` VALUES (' . implode(', ', $values) . ');';
            }

            $output[] = '';
        }

        $views = $connection->execute('SHOW FULL TABLES WHERE Table_type = "VIEW"')->fetchAll('num');
        foreach ($views as $viewRow) {
            $view = $viewRow[0];
            $createRow = $connection->execute('SHOW CREATE VIEW `' . $view . '`')->fetchAll('assoc');
            $createSql = array_values($createRow[0])[1];
            $output[] = 'DROP VIEW IF EXISTS `' . $view . '`;';
            $output[] = $createSql . ';';
            $output[] = '';
        }

        $output[] = 'SET FOREIGN_KEY_CHECKS=1;';

        return implode(PHP_EOL, $output) . PHP_EOL;
    }
}
