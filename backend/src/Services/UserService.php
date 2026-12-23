<?php

namespace Marcos\Service;

use Marcos\Exception\EmailAlreadyRegisteredException;
use Marcos\Models\User;
use Marcos\Repository\UserRepository;
use RuntimeException;

class UserService
{
    public function __construct(private UserRepository $userRepository){}

    public function registerUser(User $user): bool
    {
        $email = $user->getEmail();

        if($this->userRepository->verifyEmailExist($email)){
            throw new EmailAlreadyRegisteredException('The email is already registered');
        }

        return $this->userRepository->registerUser($user);
    }
}