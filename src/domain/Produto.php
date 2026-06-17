<?php

namespace Rodrigotavaresferreira\Lojavendeproduto\domain;

use Rodrigotavaresferreira\Lojavendeproduto\domain\exceptions\EstoqueInsuficienteException;
use Rodrigotavaresferreira\Lojavendeproduto\domain\exceptions\QuantidadeInvalidaException;

Class Produto{

    private int $id;
    private string $nome;
    private int $quantidadeEmEstoque;

    public function __construct(int $id, string $nome, int $quantidadeEmEstoque)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->quantidadeEmEstoque = $quantidadeEmEstoque;
    }

    public function vender(int $quantidade):void
    {
        if($quantidade <= 0):
            throw new QuantidadeInvalidaException();
        endif;

        if($quantidade > $this->quantidadeEmEstoque):
            throw new EstoqueInsuficienteException();
        endif;

        $this->quantidadeEmEstoque = $this->quantidadeEmEstoque - $quantidade; // Alteração do Estado
    }

    public function id(): int{
        return $this->id;
    }

    public function nome(): string{
        return $this->nome;
    }

    public function quantidadeEmEstoque(): int
    {
        return $this->quantidadeEmEstoque;
    }
} 