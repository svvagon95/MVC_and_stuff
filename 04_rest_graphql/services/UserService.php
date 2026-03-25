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

    public function getUser(int $id): ?array
    {
        return $this->userRepository->getById($id);
    }

    public function createUser(string $name, string $email = ''): array
    {
        return $this->userRepository->create($name, $email);
    }

    public function updateUser(int $id, string $name, string $email = ''): ?array
    {
        return $this->userRepository->update($id, $name, $email);
    }

    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }
}