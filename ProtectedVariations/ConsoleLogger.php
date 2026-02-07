<?php

namespace ProtectedVariations;

class ConsoleLogger implements Logger
{
    public function log(string $message): void
    {
        echo $message . PHP_EOL;
    }
}
