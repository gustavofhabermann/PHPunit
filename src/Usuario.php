<?php

require_once __DIR__ . '/Email.php';

class Usuario
{
    private Email $email;

    public function __construct(Email $email)
    {
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return (string) $this->email;
    }
}