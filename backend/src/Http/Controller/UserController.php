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
            if (!$this->userService->registerUser($user)) {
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
}
