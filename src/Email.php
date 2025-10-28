<?php
class Email
{
    private $email;

    private function __construct(string $email)
    {
        $this->validarEmail($email);

        $this->email = $email;
    }

    public static function retornarInstancia(string $email): self
    {
        return new self($email);
    }

    public function __toString(): string
    {
        return $this->email;
    }

    private function validarEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException(
                sprintf(
                    '"%s" não é um endereço de e-mail válido',
                    $email
                )
            );
        }
    }
}
