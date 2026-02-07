<?php

namespace PureFabrication;

class UserRepository
{
    public function save(User $user): void
    {
        echo "Saving user to database";
    }
}
