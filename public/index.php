<?php

use Core\Router;

header('Content-Type: application/json');

require_once __DIR__ . '/../vendor/autoload.php';

// Obtenemos el metodo HTTP y la URI solicitada
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Eliminamos la raiz de la ruta si es necesario
$uri = str_replace('/gonzalez_gomez_laura_DWES03_TE2/public', '', $uri);

$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

// Creamos una instancia del enrutador y despachamos la solicitud
$router = new Router();
$response = $router->dispatch($method, $uri);

// Enviamos la respuesta al cliente
http_response_code($response['code']);
echo json_encode($response);