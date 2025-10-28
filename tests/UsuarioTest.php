<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Email.php';
require_once __DIR__ . '/../src/Usuario.php';

class UsuarioTest extends TestCase
{
    public function testGetEmailComMock(): void
    {
        //Cria um mock da classe Email
        $emailMock = $this->createMock(Email::class);

        //Define o comportamento di método toString
        $emailMock->method('__toString')->willReturn('teste_mock@teste.com');

        //cria um usuario usando mock
        $usuario = new Usuario($emailMock);
        
        //valida o comportamento
        $this->assertEquals('teste_mock@teste.com', $usuario->getEmail());
    }
}