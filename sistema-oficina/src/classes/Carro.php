<?php

class Carro {
    public $marca;
    public $modelo;
    public $ano;
    public $cor;
    public $placa;

    public function __construct($marca, $modelo, $ano, $cor, $placa) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->cor = $cor;
        $this->placa = $placa;
    }
}