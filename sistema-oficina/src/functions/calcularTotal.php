<?php

function calcularTotalServico(Servico $servico) {
    $total = $servico->custoMaoDeObra;
    foreach ($servico->produtosUtilizados as $produto) {
        $total += $produto->preco;
    }
    return $total;
}