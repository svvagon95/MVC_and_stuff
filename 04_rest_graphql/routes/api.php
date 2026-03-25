<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$service = new UserService(new UserRepository(getPDO()));
$controller = new UserApiController($service);

if ($uri === '/api/users' && $method === 'GET') {
    $controller->index();
    exit;
}

if ($uri === '/api/users' && $method === 'POST') {
    $controller->store();
    exit;
}

if (preg_match('#^/api/users/(\d+)$#', $uri, $matches) && $method === 'PUT') {
    $controller->update((int)$matches[1]);
    exit;
}

if (preg_match('#^/api/users/(\d+)$#', $uri, $matches) && $method === 'DELETE') {
    $controller->destroy((int)$matches[1]);
    exit;
}

http_response_code(404);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['error' => 'Not found'], JSON_UNESCAPED_UNICODE);