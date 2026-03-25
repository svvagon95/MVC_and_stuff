<?php

use function DI\autowire;

class UserServiceProvider
{
    public static function definitions(): array
    {
        return [
            UserRepositoryInterface::class => autowire(UserRepository::class),
            UserService::class => autowire(),
            'UserServiceProvider' => self::class,
        ];
    }
}