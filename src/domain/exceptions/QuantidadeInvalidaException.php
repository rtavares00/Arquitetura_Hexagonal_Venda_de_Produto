<?php

namespace Rodrigotavaresferreira\Lojavendeproduto\domain\exceptions;

use Exception;

class QuantidadeInvalidaException extends Exception
{
    public function __construct(string $mensagem = "Não tem como vender uma quantidade Inferior ou Igual a 0")
    {
        parent::__construct($mensagem);
    }
}
