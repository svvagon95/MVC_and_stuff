<?php

$container = require __DIR__ . '/../config/container.php';

echo '<pre>';

echo "Проверка 1: регистрация сервиса в контейнере\n";
print_r($container->get(UserService::class)->getUsers());

echo "\n\nПроверка 2: внедрение зависимостей через контейнер\n";
$service = $container->get(UserService::class);
print_r($service->getUsers());

echo "\n\nПроверка 3: сервис-провайдер зарегистрирован\n";
print_r($container->get('UserServiceProvider'));

echo '</pre>';