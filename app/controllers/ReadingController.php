<?php

namespace App\Controllers;

use App\Models\CsvDataHandler;

class ReadingController
{
    private array $fields = [
        'id',
        'book_id',
        'fecha_inicio',
        'fecha_fin',
        'valoracion',
        'notas'
    ];

    private CsvDataHandler $csv;

    public function __construct()
    {
        $csvFile = __DIR__ . '/../../data/readings.csv';
        $this->csv = new CsvDataHandler($csvFile, $this->fields);
    }

    //GET /Readings
    public function getAll(): array
    {
        $readings = $this->csv->readAll();
        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Lista de lecturas obtenida correctamente',
            'data' => $readings
        ];
    }
    // GET /Readings/{id}
    public function getById(int $id): array
    {
        $reading = $this->csv->findById($id);
        if (!$reading) {
            return [
                'status' => 'error',
                'code' => 404,
                'message' => 'Lectura no encontrada',
            ];
        } 
        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Lectura obtenida correctamente',
            'data' => $reading
        ];
    }
    // POST /Readings
    public function create(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            return [
                'status' => 'error',
                'code' => 400,
                'message' => 'Datos inválidos',
            ];
        }

        $this->csv->insert($data);

        return [
            'status' => 'success',
            'code' => 201,
            'message' => 'Lectura creada correctamente',
            'data' => $data
        ];
    }

    // PUT /Readings/{id}
    public function update(int $id): array
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            return [
                'status' => 'error',
                'code' => 400,
                'message' => 'Datos inválidos',
            ];
        }

        $updated = $this->csv->update($id, $data);

        if (!$updated) {
            return [
                'status' => 'error',
                'code' => 404,
                'message' => 'Lectura no encontrada',
            ];
        }

        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Lectura actualizada correctamente',
            'data' => $data
        ];
    }
    // DELETE /Readings/{id}
    public function delete(int $id): array
    {
        $deleted = $this->csv->delete($id);

        if (!$deleted) {
            return [
                'status' => 'error',
                'code' => 404,
                'message' => 'Lectura no encontrada',
            ];
        }

        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Lectura eliminada correctamente',
        ];
    }
}