<?php

namespace Marcos\Service;

use InvalidArgumentException;
use Marcos\Exception\EmailAlreadyRegisteredException;
use Marcos\Exception\UserNotFoundException;
use Marcos\Models\User;
use Marcos\Repository\UserRepository;

class UserService
{
    public function __construct(private UserRepository $userRepository) {}

    public function registerUser(User $user): bool
    {
        $email = $user->getEmail();

        if ($this->userRepository->verifyEmailExist($email)) {
            throw new EmailAlreadyRegisteredException('The email is already registered');
        }

        return $this->userRepository->registerUser($user);
    }

    public function deleteUser(int $id): bool
    {
        if (!$this->userRepository->findById($id)) {
            throw new UserNotFoundException('User not found');
        }
        return $this->userRepository->deleteUser($id);
    }

    public function updateUser(User $user): bool
    {
        if (!$this->userRepository->findById($user->getId())) {
            throw new UserNotFoundException('User not found');
        }

        return $this->userRepository->updateUser($user);
    }

    public function  listUserAll(): array
    {
        return $this->userRepository->listUserAll();
    }

    public function search(string $search)
    {
        return $this->userRepository->search($search);
    }

    public function filterUserByStatus(string $status)
    {
        if (!in_array($status, ['active', 'inactive'], true)) {
            throw new InvalidArgumentException('Status invalid.');
        }

        return $this->userRepository->filterUserByStatus($status);
    }
}
