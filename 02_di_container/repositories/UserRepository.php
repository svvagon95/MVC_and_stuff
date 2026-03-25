<?php

class UserRepository implements UserRepositoryInterface
{
    public function getAll(): array
    {
        return [
            ['id' => 1, 'name' => 'Иван'],
            ['id' => 2, 'name' => 'Мария'],
            ['id' => 3, 'name' => 'Алексей'],
        ];
    }
}