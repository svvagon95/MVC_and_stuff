<?php

use DI\ContainerBuilder;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../repositories/UserRepositoryInterface.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../providers/UserServiceProvider.php';

$builder = new ContainerBuilder();

$builder->addDefinitions(UserServiceProvider::definitions());

return $builder->build();