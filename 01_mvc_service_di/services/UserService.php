<?php

class UserService
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function getUsers(): array
    {
        return $this->userRepository->getAll();
    }
}