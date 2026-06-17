<?php

namespace Rodrigotavaresferreira\Lojavendeproduto\domain\exceptions;

use Exception;

class EstoqueInsuficienteException extends Exception
{
    public function __construct(string $mensagem = "A Quantidade do Produto a ser vendida excede a quantidade disponível em estoque")
    {
        parent::__construct($mensagem);
    }
}
