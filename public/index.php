<?php

use Core\Router;

header('Content-Type: application/json');

require_once __DIR__ . '/../vendor/autoload.php';
// Obtenemos el metodo HTTP y la URI solicitada
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Eliminamos el prefijo public de la ruta si es necesario
$basePath = '/public';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Creamos una instancia del enrutador y despachamos la solicitud
$router = new Router();
$response = $router->dispatch($method, $uri);

// Enviamos la respuesta al cliente
http_response_code($response['code']);
echo json_encode($response);