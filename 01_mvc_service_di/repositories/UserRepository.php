<?php

class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT id, name, email FROM users");
        $rows = $stmt->fetchAll();

        $users = [];

        foreach ($rows as $row) {
            $users[] = new User(
                (int)$row['id'],
                $row['name'],
                $row['email']
            );
        }

        return $users;
    }
}