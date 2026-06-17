<?php

require_once __DIR__ . '/vendor/autoload.php';

use Rodrigotavaresferreira\Lojavendeproduto\adapter\ProdutoRepositoryEmMemoria;
use Rodrigotavaresferreira\Lojavendeproduto\usecase\VenderProduto;
use Rodrigotavaresferreira\Lojavendeproduto\domain\exceptions\EstoqueInsuficienteException;
use Rodrigotavaresferreira\Lojavendeproduto\domain\exceptions\QuantidadeInvalidaException;

$repositorio = new ProdutoRepositoryEmMemoria();
$useCase = new VenderProduto($repositorio,1 /* ID DO PRODUTO */, 2/* QUANTIDADE VENDIDA */);
$useCase->performAction();
