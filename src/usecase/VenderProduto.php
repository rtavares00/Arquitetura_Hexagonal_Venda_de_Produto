<?php
namespace Rodrigotavaresferreira\Lojavendeproduto\usecase;
use Rodrigotavaresferreira\Lojavendeproduto\port\ProdutoRepository;

class VenderProduto{

    private ProdutoRepository $repositorio;
    private int $idProduto;
    // private string $nomeProduto;      // campo morto: produto vem do repositorio
    // private int $quantidadeEstoque;   // campo morto: estoque vem do repositorio
    private int $quantidadeVendida;

    public function __construct(
        ProdutoRepository $repositorio,
        int $idProduto,
        // string $nomeProduto,        // campo morto
        // int $quantidadeEstoque,     // campo morto
        int $quantidadeVendida
    )
    {
        $this->repositorio = $repositorio;
        $this->idProduto = $idProduto;
        // $this->nomeProduto = $nomeProduto;            // campo morto
        // $this->quantidadeEstoque = $quantidadeEstoque; // campo morto
        $this->quantidadeVendida = $quantidadeVendida;
    }

    public function performAction():void{
        $produto = $this->repositorio->get($this->idProduto);
        $produto->vender($this->quantidadeVendida);
        $this->repositorio->save($produto);
        echo "performAction() \n\n";
        echo "Produto Vendido: ".$produto->nome()." | Quantidade em Estoque (APÓS A VENDA): ".$produto->quantidadeEmEstoque()." | Quantidade Vendida: ".$this->quantidadeVendida;

    }

}