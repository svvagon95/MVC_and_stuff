<?php

class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT id, name, email FROM users")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, name, email FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(string $name, string $email = ''): array
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (name, email) VALUES (:name, :email)"
        );

        $stmt->execute([
            'name' => $name,
            'email' => $email,
        ]);

        $id = (int) $this->pdo->lastInsertId();

        return $this->getById($id);
    }

    public function update(int $id, string $name, string $email = ''): ?array
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users SET name = :name, email = :email WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'email' => $email,
        ]);

        return $this->getById($id);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}