<?php

require_once __DIR__ . '/../src/Email.php';
use Email;


//Para o PHPUnit saber que é um teste os metodos precisam do prefixo "test".
class EmailTest extends PHPUnit\Framework\TestCase{

    //Validar o tipo da instancia retornada
    public function testValidarTipoDaInstancia(): void{
        $this->assertInstanceOf(
            Email::class,
            Email::retornarInstancia('teste@teste.com')
        );
    }

    // Recebe 2 parametros e retorna se eles são iguais
    public function testTestarRetornoDaInstancia(): void
    {
        $this->assertEquals(
            'teste2@teste.com',
            Email::retornarInstancia('teste2@teste.com')
        );
    }

    //Diferença entre assert e expect
    // Assert: Afirma que o valor passado e o valor recebido sao do mesmo tipo 1° mesmo tipo de obj e no 2° mesmo tipo primitivo.
    // Expect: Já o expect espera que o nosso teste lançe uma exceção do tipo InvalidArgumentException.
    public function testRetornaExcecaoSeEmailForInvalido(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Email::retornarInstancia('teste_invalido.com');
    }

}



/*

Existe tambem outros tipos de assert:

assertTrue/assertFalse -> valida condições booleanas.
assertNull -> Verifica se uma variavel é nula.
assertContains -> Verifica se u elemento existe em 1 array ou string.
assertCount -> Valida o numero de itens dentro de 1 array ou itera.

*/