<?php

class UserController
{
    public function __construct(private UserService $userService)
    {
    }

    public function index(): void
    {
        $users = $this->userService->getUsers();

        require __DIR__ . '/../views/users.php';
    }
}