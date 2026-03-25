<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/users') {
    $pdo = getPDO();

    $repository = new UserRepository($pdo);
    $service = new UserService($repository);
    $controller = new UserController($service);

    $controller->index();
    exit;
}

http_response_code(404);
echo '404 Not Found';