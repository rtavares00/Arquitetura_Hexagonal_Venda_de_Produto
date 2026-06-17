<?php
namespace Rodrigotavaresferreira\Lojavendeproduto\port;
use Rodrigotavaresferreira\Lojavendeproduto\domain\Produto;

interface ProdutoRepository
{
    public function get(int $id):Produto;
    public function save(Produto $produto):bool;
}