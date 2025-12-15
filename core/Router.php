<?php
namespace Core;

use App\Controllers\BookController;
use App\Controllers\ReadingController;

class Router
{
    public function dispatch(string $method, string $uri):array {
        $uri = trim($uri, '/');
        $segments = explode('/', $uri);
        $resource = $segments[0] ?? null;
        $id = $segments[1] ?? null;

        switch ($resource) {
            case 'books':
                $controller = new BookController();
                return $this->handleCrud($controller, $method, $id);
            case 'readings':
                $controller = new ReadingController();
                return $this->handleCrud($controller, $method, $id);
            default:
                return [
                    'status' => 'error',
                    'code' => 404,
                    'message' => 'Ruta no encontrada'
            ];
        }
    }

    private function handleCrud($controller, string $method, $id): array {
        if ($method === 'GET') {
            return $id
                ? $controller->getById((int)$id)
                : $controller->getAll();
        }

        if ($method === 'POST') {
            return $controller->create();
        }

        if ($method === 'PUT') {
            if (!$id) {
                return [
                    'status' => 'error',
                    'code' => 400,
                    'message' => 'ID es requerido para actualizar'
                ];
            }
            return $controller->update((int)$id);
        }

        if ($method === 'DELETE') {
            if (!$id) {
                return [
                    'status' => 'error',
                    'code' => 400,
                    'message' => 'ID es requerido para eliminar'
                ];
            }
            return $controller->delete((int)$id);
        }

        return [
            'status' => 'error',
            'code' => 405,
            'message' => 'Método no permitido'
        ];
    }
}
