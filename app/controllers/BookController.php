<?php

namespace App\Controllers;

use App\Models\CsvDataHandler;

class BookController
{
    private array $fields = [
    'id',
    'titulo',
    'autor',
    'genero',
    'paginas',
    'sinopsis',
    'isbn',
    'caratula'
    ];

    private CsvDataHandler $csv;

    public function __construct()
    {
        $csvFile = __DIR__ . '/../../data/books.csv';
        $this->csv = new CsvDataHandler($csvFile, $this->fields);
    }

    //GET /Books
    public function getAll(): array
    {
        $books = $this->csv->readAll();
        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Lista de libros obtenida correctamente',
            'data' => $books
        ];
    }

    // GET /Books/{id}
    public function getById(int $id): array
    {
        $book = $this->csv->findById($id);
        if (!$book) {
            return [
                'status' => 'error',
                'code' => 404,
                'message' => 'Libro no encontrado',
                'data' => null
            ];
        } 
        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Libro obtenido correctamente',
            'data' => $book
        ];
    }

    // POST /Books
    public function create(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            return [
                'status' => 'error',
                'code' => 400,
                'message' => 'Datos inválidos'
            ];
        }

        $this->csv->insert($data);

        return [
            'status' => 'success',
            'code' => 201,
            'message' => 'Libro creado'
        ];
    }

    // PUT /Books/{id}
    public function update(int $id): array
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            return [
                'status' => 'error',
                'code' => 400,
                'message' => 'Datos inválidos'
            ];
        }

        $updated = $this->csv->update($id, $data);

        if (!$updated) {
            return [
                'status' => 'error',
                'code' => 404,
                'message' => 'Libro no encontrado'
            ];
        }

        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Libro actualizado'
        ];
    }

    // DELETE /Books/{id}
    public function delete(int $id): array
    {
        $deleted = $this->csv->delete($id);

        if (!$deleted) {
            return [
                'status' => 'error',
                'code' => 404,
                'message' => 'Libro no encontrado'
            ];
        }

        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Libro eliminado'
        ];
    }
}
