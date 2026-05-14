<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\Filesystem\Folder;

class BackupsController extends AppController
{
    protected function getBackupPath(): string
    {
        $path = ROOT . DS . 'salva';
        (new Folder($path, true, 0755));
        return $path;
    }

    public function index()
    {
        $connection = ConnectionManager::get('default');
        $config = (array)ConnectionManager::getConfig('default');
        $database = isset($config['database']) ? $config['database'] : 'simcen';

        $filename = 'sqldump-' . $database . '-' . date('Ymd-His') . '.sql';
        $fullpath = $this->getBackupPath() . DS . $filename;

        file_put_contents($fullpath, $this->generateBackup($connection, $database));

        $this->RegistrarTraza(1, 'Backups', $filename);
        $this->Flash->success(__('La salva de la base de datos fue generada.'));
        return $this->redirect(['action' => 'restore']);
    }

    public function restore($filename = null)
    {
        $backupPath = $this->getBackupPath();

        if ($filename === null) {
            if ($this->request->is('post')) {
                $uploadedFile = $this->request->getData('backup_file');
                if (!$uploadedFile || !method_exists($uploadedFile, 'getError') || $uploadedFile->getError() !== UPLOAD_ERR_OK) {
                    $this->Flash->error(__('Seleccione un archivo SQL valido para restaurar o registrar la salva.'));
                    return $this->redirect(['action' => 'restore']);
                }

                $clientName = (string)$uploadedFile->getClientFilename();
                if (strtolower(pathinfo($clientName, PATHINFO_EXTENSION)) !== 'sql') {
                    $this->Flash->error(__('Solo se admiten archivos con extension .sql.'));
                    return $this->redirect(['action' => 'restore']);
                }

                $safeName = preg_replace('/[^A-Za-z0-9._-]/', '-', basename($clientName));
                $targetName = 'upload-' . date('Ymd-His') . '-' . $safeName;
                $uploadedFile->moveTo($backupPath . DS . $targetName);

                $this->Flash->success(__('La salva SQL fue cargada correctamente. Ya puede restaurarla desde el listado.'));
                return $this->redirect(['action' => 'restore']);
            }

            $files = array_values(array_filter(scandir($backupPath), function ($item) {
                return !in_array($item, ['.', '..'], true);
            }));
            rsort($files);
            $this->set('files', $files);
            $this->set('vacio', empty($files));
            return null;
        }

        $fullpath = $backupPath . DS . basename((string)$filename);
        if (!is_file($fullpath)) {
            $this->Flash->error(__('Archivo de salva incorrecto.'));
            return $this->redirect(['action' => 'restore']);
        }

        $sql = file_get_contents($fullpath);
        if ($sql === false) {
            $this->Flash->error(__('No fue posible leer la salva seleccionada.'));
            return $this->redirect(['action' => 'restore']);
        }

        $connection = ConnectionManager::get('default');
        $statements = $this->splitSqlStatements($sql);

        try {
            foreach ($statements as $statement) {
                $trimmed = trim($statement);
                if ($trimmed === '' || strpos($trimmed, '--') === 0 || strpos($trimmed, '#') === 0) {
                    continue;
                }
                $connection->execute($trimmed);
            }
        } catch (\Throwable $e) {
            $this->Flash->error(__('No se pudo restaurar la salva actual. Revise compatibilidad y estructura SQL.'));
            return $this->redirect(['action' => 'restore']);
        }

        $this->RegistrarTraza(2, 'Backups', $filename);
        $this->Flash->success(__('La restauracion de la base de datos fue exitosa.'));
        return $this->redirect(['action' => 'restore']);
    }

    public function delete($filename = null)
    {
        $file = $this->getBackupPath() . DS . basename((string)$filename);
        if (is_file($file) && unlink($file)) {
            $this->RegistrarTraza(3, 'Backups', $filename);
            $this->Flash->success(__('Archivo de salva eliminado.'));
        } else {
            $this->Flash->error(__('No fue posible eliminar la salva.'));
        }

        return $this->redirect(['action' => 'restore']);
    }

    public function isAuthorized(): bool
    {
        return (string)$this->getAuthUser('role_id') === '1';
    }

    protected function generateBackup($connection, string $database): string
    {
        $output = [];
        $driver = $connection->getDriver();
        $output[] = '-- Salva generada por SimCen';
        $output[] = '-- Base de datos: ' . $database;
        $output[] = 'SET FOREIGN_KEY_CHECKS=0;';
        $output[] = '';

        $tables = $connection->execute('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')->fetchAll('num');
        foreach ($tables as $tableRow) {
            $table = $tableRow[0];
            $createRow = $this->fetchFirstAssoc($connection, 'SHOW CREATE TABLE `' . $table . '`');
            $createSql = array_values($createRow)[1];

            $output[] = 'DROP TABLE IF EXISTS `' . $table . '`;';
            $output[] = $createSql . ';';

            $rows = $this->fetchAssoc($connection, 'SELECT * FROM `' . $table . '`');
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
            $createRow = $this->fetchFirstAssoc($connection, 'SHOW CREATE VIEW `' . $view . '`');
            $createSql = array_values($createRow)[1];
            $output[] = 'DROP VIEW IF EXISTS `' . $view . '`;';
            $output[] = $createSql . ';';
            $output[] = '';
        }

        $output[] = 'SET FOREIGN_KEY_CHECKS=1;';
        return implode(PHP_EOL, $output) . PHP_EOL;
    }

    protected function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $buffer = '';
        $inString = false;
        $length = strlen($sql);

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $prev = $i > 0 ? $sql[$i - 1] : '';

            if ($char === "'" && $prev !== '\\') {
                $inString = !$inString;
            }

            if ($char === ';' && !$inString) {
                $statements[] = $buffer;
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        if (trim($buffer) !== '') {
            $statements[] = $buffer;
        }

        return $statements;
    }
}
