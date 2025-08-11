<?php

class Cliente {
    public $nome;
    public $cpf;
    public $email;
    public $telefone;
    public $endereco;
    public $dataCadastro;
    public $pontosFidelidade;
    public $observacoes;
    public $carro; 
    public $historicoServicos; 

    public function __construct($nome, $cpf, $email, $telefone, $endereco, $dataCadastro, $pontosFidelidade, $observacoes, Carro $carro, array $historicoServicos) {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->endereco = $endereco;
        $this->dataCadastro = $dataCadastro;
        $this->pontosFidelidade = $pontosFidelidade;
        $this->observacoes = $observacoes;
        $this->carro = $carro;
        $this->historicoServicos = $historicoServicos;
    }
}