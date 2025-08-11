<?php

class Produto {
    public $nome;
    public $codigo;
    public $preco;
    public $fornecedor;
    public $estoque;
    public $categoria;
    public $garantiaMeses;
    public $descricaoDetalhada;
    public $dataEntrada;
    public $localizacaoEstoque;

    public function __construct($nome, $codigo, $preco, $fornecedor, $estoque, $categoria, $garantiaMeses, $descricaoDetalhada, $dataEntrada, $localizacaoEstoque) {
        $this->nome = $nome;
        $this->codigo = $codigo;
        $this->preco = $preco;
        $this->fornecedor = $fornecedor;
        $this->estoque = $estoque;
        $this->categoria = $categoria;
        $this->garantiaMeses = $garantiaMeses;
        $this->descricaoDetalhada = $descricaoDetalhada;
        $this->dataEntrada = $dataEntrada;
        $this->localizacaoEstoque = $localizacaoEstoque;
    }
}