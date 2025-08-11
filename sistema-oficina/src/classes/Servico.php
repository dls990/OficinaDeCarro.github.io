<?php

class Servico {
    public $tipoServico;
    public $custoMaoDeObra;
    public $duracaoHoras;
    public $dataRealizacao;
    public $produtosUtilizados; 

    public function __construct($tipoServico, $custoMaoDeObra, $duracaoHoras, $dataRealizacao, array $produtosUtilizados) {
        $this->tipoServico = $tipoServico;
        $this->custoMaoDeObra = $custoMaoDeObra;
        $this->duracaoHoras = $duracaoHoras;
        $this->dataRealizacao = $dataRealizacao;
        $this->produtosUtilizados = $produtosUtilizados;
    }
}