<?php

namespace ProtectedVariations;

class UserService
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function register(string $email): void
    {
        $this->logger->log("User registered: {$email}");
    }
}
