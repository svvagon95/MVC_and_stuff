<?php

class UserService
{
    public function __construct(private UserRepositoryInterface $userRepository)
    {
    }

    public function getUsers(): array
    {
        return $this->userRepository->getAll();
    }
}