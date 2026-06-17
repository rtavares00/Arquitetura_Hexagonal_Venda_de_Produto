<?php
namespace Rodrigotavaresferreira\Lojavendeproduto\adapter;

use Rodrigotavaresferreira\Lojavendeproduto\port\ProdutoRepository;
use Rodrigotavaresferreira\Lojavendeproduto\domain\Produto;

final class ProdutoRepositoryEmMemoria implements ProdutoRepository{

    /** @var Produto[] lista de produtos */
    private array $produtos = [];

    public function __construct(){
        // Dados fake para teste em memoria
        array_push($this->produtos, new Produto(1, "Teclado Mecanico", 10));
        array_push($this->produtos, new Produto(2, "Mouse Gamer", 5));
        array_push($this->produtos, new Produto(3, "Monitor 24 polegadas", 8));
    }

    public function get(int $id):Produto
    {
        foreach ($this->produtos as $produto) {
            if ($produto->id() === $id) {
                return $produto;
            }
        }

        throw new \RuntimeException("Produto nao encontrado: id $id");
    }

    public function save(Produto $produto):bool
    {
        foreach ($this->produtos as $indice => $existente) {
            if ($existente->id() === $produto->id()) {
                $this->produtos[$indice] = $produto;
                return true;
            }
        }

        array_push($this->produtos, $produto);
        return true;
    }
}