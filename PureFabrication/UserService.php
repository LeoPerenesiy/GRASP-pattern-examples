<?php

namespace PureFabrication;

class UserService
{
    public function __construct(
        private UserRepository $repository
    ) {}

    public function register(string $email): void
    {
        $user = new User($email);

        $this->repository->save($user);

        echo "Sending welcome email";
    }
}
