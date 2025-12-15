<?php
namespace App\Models;

class CsvDataHandler
{
    private string $csvFile;     // Ruta completa al CSV
    private array $fields;       // Cabeceras en orden
    private string $delimiter;   // Separador (;)
     
    public function __construct(string $csvFile, array $fields, string $delimiter = ';')
    {
        $this->csvFile = $csvFile;
        $this->fields = $fields;
        $this->delimiter = $delimiter;

        // Si el archivo no existe, lo creamos con cabecera
        if (!file_exists($this->csvFile)) {
            $this->saveAll([]);
        }
    }

    /**
     * Leer todas las filas del CSV
     */
    public function readAll(): array
    {
        $rows = [];

        if (!file_exists($this->csvFile)) {
            return $rows;
        }

        // Abrimos archivo
        $handle = fopen($this->csvFile, 'r');
        if ($handle === false) {
            return $rows;
        }

        // Leemos la cabecera
        $header = fgetcsv($handle, 0, $this->delimiter);
        if ($header === false) {
            fclose($handle);
            return $rows;
        }

        // Leemos filas
        while (($data = fgetcsv($handle, 0, $this->delimiter)) !== false) {
            $row = [];
            foreach ($header as $i => $colName) {
                $row[$colName] = $data[$i] ?? '';
            }
            $rows[] = $row;
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Guardar todas las filas (reescribir CSV completo)
     */
    public function saveAll(array $rows): bool
    {
        $tempFile = $this->csvFile . '.tmp';

        $handle = fopen($tempFile, 'w');
        if ($handle === false) {
            return false;
        }

        // Escribir cabecera
        fputcsv($handle, $this->fields, $this->delimiter);

        // Escribir registros
        foreach ($rows as $row) {
            $line = [];
            foreach ($this->fields as $f) {
                $line[] = $row[$f] ?? '';
            }
            fputcsv($handle, $line, $this->delimiter);
        }

        fflush($handle);
        fclose($handle);

        // Reemplazar original
        rename($tempFile, $this->csvFile);

        return true;
    }

    /**
     * Obtener el siguiente ID disponible
     */
    public function nextId(): int
    {
        $rows = $this->readAll();

        $max = 0;
        foreach ($rows as $r) {
            $id = isset($r['id']) ? (int)$r['id'] : 0;
            if ($id > $max) {
                $max = $id;
            }
        }

        return $max + 1;
    }

    /**
     * Buscar una fila por id
     */
    public function findById($id): ?array
    {
        $rows = $this->readAll();

        foreach ($rows as $row) {
            if ((string)$row['id'] === (string)$id) {
                return $row;
            }
        }
        return null;
    }

    /**
     * Insertar un registro nuevo
     */
    public function insert(array $data): array
    {
        $rows = $this->readAll();
        $newId = $this->nextId();

        $entry = ['id' => (string)$newId];

        foreach ($this->fields as $f) {
            if ($f === 'id') continue;
            $entry[$f] = $data[$f] ?? '';
        }

        $rows[] = $entry;
        $this->saveAll($rows);

        return $entry;
    }

    /**
     * Actualizar un registro por id
     */
    public function update($id, array $data): ?array
    {
        $rows = $this->readAll();
        $updated = null;

        foreach ($rows as $index => $row) {
            if ((string)$row['id'] === (string)$id) {

                foreach ($this->fields as $f) {
                    if ($f === 'id') continue;
                    if (isset($data[$f])) {
                        $rows[$index][$f] = $data[$f];
                    }
                }

                $updated = $rows[$index];
                break;
            }
        }

        if ($updated === null) return null;

        $this->saveAll($rows);
        return $updated;
    }

    /**
     * Borrar un registro por id
     */
    public function delete($id): bool
    {
        $rows = $this->readAll();
        $newRows = [];
        $deleted = false;

        foreach ($rows as $row) {
            if ((string)$row['id'] === (string)$id) {
                $deleted = true;
                continue;
            }
            $newRows[] = $row;
        }

        if (!$deleted) return false;

        $this->saveAll($newRows);
        return true;
    }

}