<?php

class UserApiController
{
    public function __construct(private UserService $userService)
    {
    }

    private function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public function index(): void
    {
        $this->json($this->userService->getUsers());
    }

    public function store(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['name']) || trim($input['name']) === '') {
            $this->json(['error' => 'name is required'], 422);
            return;
        }

        $email = $input['email'] ?? '';
        $user = $this->userService->createUser($input['name'], $email);

        $this->json($user, 201);
    }

    public function update(int $id): void
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['name']) || trim($input['name']) === '') {
            $this->json(['error' => 'name is required'], 422);
            return;
        }

        $email = $input['email'] ?? '';
        $user = $this->userService->updateUser($id, $input['name'], $email);

        if (!$user) {
            $this->json(['error' => 'user not found'], 404);
            return;
        }

        $this->json($user);
    }

    public function destroy(int $id): void
    {
        $success = $this->userService->deleteUser($id);
        $this->json(['success' => $success]);
    }
}