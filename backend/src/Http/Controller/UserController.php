<?php

namespace Marcos\Controller;

use Marcos\Models\User;
use Marcos\Service\UserService;
use RuntimeException;

class UserController
{
    public function __construct(private UserService $userService) {}

    public function registerUser(array $data): string
    {
        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $telephone = $data['telephone'] ?? null;

        $user = new User($name, $email, $password, $telephone);

        try {
            $users = $this->userService->registerUser($user);

            if (!$users) {
                http_response_code(500);
                return json_encode(['message' => 'fail to register']);
            }

            http_response_code(201);
            return json_encode(['message' => 'created with success']);

        } catch (RuntimeException $e) {
            http_response_code(409);
            return json_encode(['errors' => $e->getMessage()]);
        }
    }

    public function deleteUser(int $id): string
    {
        try {
            $users = $this->userService->deleteUser($id);

            if (!$users) {
                http_response_code(500);
                return json_encode(['message' => 'fail to deleter']);
            }

            http_response_code(200);
            return json_encode(['message' => 'user deleted']);

        } catch (RuntimeException $e) {
            http_response_code(404);

            error_log($e->getMessage());
            return json_encode(['errors' => $e->getMessage()]);
        }
    }

    public function updateUser(User $user): string
    {
        try {
            $users = $this->userService->updateUser($user);

            if (!$users) {
                http_response_code(500);
                return json_encode(['message' => 'fail to update']);
            }

            http_response_code(200);
            return json_encode(['message' => 'user updated']);

        } catch (RuntimeException $e) {
            http_response_code(404);

            error_log($e->getMessage());
            return json_encode(['errors' => $e->getMessage()]);
        }
    }

    public function listUserAll(): string
    {
        $users = $this->userService->listUserAll();

        if (!$users) {
            http_response_code(500);
            return json_encode(['message' => 'fail to list']);
        }

        http_response_code(200);
        return json_encode(['users' => $users]);
    }

    public function search(string $search): string
    {
        $users = $this->userService->search($search);

        if (empty($users)) {
            http_response_code(404);
            return json_encode(['message' => 'No users found']);
        }

        http_response_code(200);
        return json_encode(['users' => $users]);
    }

    public function filterUserByStatus(string $status)
    {
        $users = $this->userService->filterUserByStatus($status);
        if(empty($users)){
            http_response_code(404);
            return json_encode(['message' => 'No users found']);
        }
    }
}
