<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;
use RuntimeException;
use Throwable;

class BackupSagras extends BaseCommand
{
    protected $group = 'Sagras';
    protected $name = 'sagras:backup';
    protected $description = 'Exporta la estructura y los datos de la base sagras.';

    public function run(array $params)
    {
        $db = Database::connect();

        try {
            $database = $db->getDatabase();
            if ($database !== 'sagras') {
                throw new RuntimeException('La conexión no apunta a la base sagras.');
            }

            $tables = $db->listTables();
            if (empty($tables)) {
                throw new RuntimeException('No se encontraron tablas; se cancela el respaldo.');
            }

            $dir = getenv('HOME') . '/Backups/Sagras';
            if (!is_dir($dir) && !mkdir($dir, 0700, true)) {
                throw new RuntimeException('No se pudo crear la carpeta de respaldo.');
            }

            $file = $dir . '/sagras_' . date('Ymd_His') . '.sql';
            $out = fopen($file, 'x');
            if ($out === false) {
                throw new RuntimeException('No se pudo crear el archivo SQL.');
            }

            try {
                fwrite($out, "-- Respaldo de la base sagras\nSET FOREIGN_KEY_CHECKS=0;\n\n");

                foreach ($tables as $table) {
                    $escapedTable = str_replace('`', '``', $table);
                    $fields = $db->getFieldData($table);

                    $create = $db->query("SHOW CREATE TABLE `{$escapedTable}`")->getRowArray();
                    $createSql = $create['Create Table'] ?? array_values($create)[1] ?? null;
                    if (!$createSql) {
                        throw new RuntimeException("No se pudo leer la estructura de {$table}.");
                    }

                    fwrite($out, "\nDROP TABLE IF EXISTS `{$escapedTable}`;\n{$createSql};\n\n");

                    $query = $db->query("SELECT * FROM `{$escapedTable}`");
                    while ($row = $query->getUnbufferedRow('array')) {
                        $columns = [];
                        $values = [];

                        foreach ($row as $column => $value) {
                            $columns[] = '`' . str_replace('`', '``', $column) . '`';
                            if ($value === null) {
                                $values[] = 'NULL';
                            } elseif (is_int($value) || is_float($value)) {
                                $values[] = (string) $value;
                            } else {
                                $values[] = $db->escape($value);
                            }
                        }

                        $sql = 'INSERT INTO `' . $escapedTable . '` (' .
                            implode(', ', $columns) . ') VALUES (' .
                            implode(', ', $values) . ");\n";

                        if (fwrite($out, $sql) === false) {
                            throw new RuntimeException('Error escribiendo el respaldo.');
                        }
                    }

                    fwrite($out, "\n");
                }

                fwrite($out, "SET FOREIGN_KEY_CHECKS=1;\n");
            } finally {
                fclose($out);
            }

            clearstatcache(true, $file);
            if (!is_file($file) || filesize($file) < 100) {
                throw new RuntimeException('El archivo generado está vacío o incompleto.');
            }

            CLI::write('Respaldo generado: ' . $file, 'green');
            CLI::write('Tablas: ' . count($tables));
            CLI::write('Tamaño: ' . number_format(filesize($file)) . ' bytes');
            CLI::write('Nota: verifica el archivo antes de considerarlo una copia restaurable.');
        } catch (Throwable $e) {
            CLI::error('Respaldo no confirmado: ' . $e->getMessage());
        }
    }
}
