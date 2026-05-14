<?php
/**
 * Test runner bootstrap.
 *
 * Add additional configuration/setup your application needs when running
 * unit tests in this file.
 */
require dirname(__DIR__) . '/vendor/autoload.php';

require dirname(__DIR__) . '/config/bootstrap.php';

$_SERVER['PHP_SELF'] = '/';

ensureTestDatabaseReady();

function ensureTestDatabaseReady(): void
{
    if (!extension_loaded('mysqli')) {
        return;
    }

    $config = (array)\Cake\Core\Configure::read('Datasources.test');
    $host = (string)($config['host'] ?? 'localhost');
    $username = (string)($config['username'] ?? 'root');
    $password = (string)($config['password'] ?? '');
    $database = (string)($config['database'] ?? 'simcen_test');
    $port = isset($config['port']) ? (int)$config['port'] : 3306;
    $socket = isset($config['unix_socket']) ? (string)$config['unix_socket'] : null;

    $connection = mysqli_init();
    if ($connection === false) {
        return;
    }

    mysqli_report(MYSQLI_REPORT_OFF);

    if (!@$connection->real_connect($host, $username, $password, null, $port, $socket)) {
        return;
    }

    $charset = (string)($config['encoding'] ?? 'utf8mb4');
    $databaseIdentifier = '`' . str_replace('`', '``', $database) . '`';
    $connection->set_charset($charset);
    $connection->query("CREATE DATABASE IF NOT EXISTS {$databaseIdentifier} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $connection->select_db($database);

    $sentinelResult = $connection->query("SHOW TABLES LIKE 'acciones'");
    $databaseIsEmpty = $sentinelResult instanceof mysqli_result && $sentinelResult->num_rows === 0;
    if ($sentinelResult instanceof mysqli_result) {
        $sentinelResult->free();
    }

    if ($databaseIsEmpty) {
        $schemaPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'simcen-schema.sql';
        if (is_file($schemaPath)) {
            $schemaSql = file_get_contents($schemaPath);
            if ($schemaSql !== false && trim($schemaSql) !== '') {
                $connection->multi_query("SET FOREIGN_KEY_CHECKS=0;\n" . $schemaSql . "\nSET FOREIGN_KEY_CHECKS=1;");
                while ($connection->more_results() && $connection->next_result()) {
                    // Consume the full import result set chain so the connection remains usable.
                }
            }
        }
    }

    $connection->close();
}
