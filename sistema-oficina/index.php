<?php


require_once 'src/classes/Produto.php';
require_once 'src/classes/Servico.php';
require_once 'src/classes/Carro.php';
require_once 'src/classes/Cliente.php';
require_once 'src/functions/calcularTotal.php';




$oleoMotor = new Produto(
    "Óleo de Motor Sintético",
    "OL-5W30-SYN",
    75.50,
    "Fornecedor A",
    50,
    "Lubrificantes",
    12,
    "Óleo 5W-30 de alta performance para motores modernos.",
    "2025-06-15",
    "Prateleira 1A"
);
$filtroOleo = new Produto(
    "Filtro de Óleo",
    "FLT-OIL-001",
    25.00,
    "Fornecedor B",
    100,
    "Filtros",
    6,
    "Filtro de óleo padrão para a maioria dos veículos.",
    "2025-06-18",
    "Prateleira 2B"
);
$pastilhasFreio = new Produto(
    "Pastilha de Freio Dianteira",
    "BRK-PAD-FRT",
    180.00,
    "Fornecedor C",
    30,
    "Freios",
    18,
    "Pastilhas de cerâmica de alta durabilidade.",
    "2025-07-01",
    "Prateleira 5C"
);
$produtoGenerico = new Produto(
    "Líquido de Limpeza",
    "LIM-GERAL-01",
    15.00,
    "Fornecedor D",
    200,
    "Químicos",
    3,
    "Líquido desengraxante multiuso.",
    "2025-08-01",
    "Prateleira 10D"
);


$servicoTrocaOleo = new Servico(
    "Troca de Óleo e Filtro",
    50.00,
    1.5,
    "2025-08-11",
    [$oleoMotor, $filtroOleo, $produtoGenerico]
);
$servicoRevisaoFreios = new Servico(
    "Revisão e Troca de Freios",
    120.00,
    2.5,
    "2025-08-05",
    [$pastilhasFreio]
);


$carroDoJoao = new Carro(
    'Volkswagen',
    'Gol',
    '2018',
    'Prata',
    'ABC-1234'
);
$carroDaMaria = new Carro(
    'Toyota',
    'Corolla',
    '2022',
    'Branco',
    'XYZ-5678'
);


$clientes = [
    new Cliente(
        "João da Silva",
        "123.456.789-00",
        "joao.silva@email.com",
        "(11) 98765-4321",
        "Rua das Palmeiras, 100 - Bairro Centro",
        "2025-07-20",
        150,
        "Sempre agendar com 1 semana de antecedência.",
        $carroDoJoao,
       
        [$servicoTrocaOleo, $servicoRevisaoFreios]
    ),
    new Cliente(
        "Maria de Souza",
        "987.654.321-00",
        "maria.souza@email.com",
        "(11) 91234-5678",
        "Avenida Brasil, 500 - Bairro Morumbi",
        "2025-08-01",
        50,
        "Cliente novo, veio por indicação.",
        $carroDaMaria,
        [$servicoRevisaoFreios]
    ),
];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Oficina</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
    <div class="container">
        <h1>Relatório de Clientes e Serviços</h1>

        <?php foreach ($clientes as $cliente): ?>
            <div class="cliente-card">
                <div class="cliente-info">
                    <h2><?php echo htmlspecialchars($cliente->nome); ?></h2>
                    <p><strong>CPF:</strong> <?php echo htmlspecialchars($cliente->cpf); ?></p>
                    <p><strong>Contato:</strong> <?php echo htmlspecialchars($cliente->email); ?> | <?php echo htmlspecialchars($cliente->telefone); ?></p>
                    <p><strong>Endereço:</strong> <?php echo htmlspecialchars($cliente->endereco); ?></p>
                    <p><strong>Carro:</strong> <?php echo htmlspecialchars("{$cliente->carro->marca} {$cliente->carro->modelo} ({$cliente->carro->ano}) - Placa: {$cliente->carro->placa}"); ?></p>
                </div>

                <div class="servicos-historico">
                    <h3>Histórico de Serviços</h3>
                    <?php foreach ($cliente->historicoServicos as $servico): ?>
                        <div class="servico-item">
                            <h4><?php echo htmlspecialchars($servico->tipoServico); ?></h4>
                            <p><strong>Data:</strong> <?php echo htmlspecialchars($servico->dataRealizacao); ?></p>
                            <p><strong>Duração:</strong> <?php echo htmlspecialchars($servico->duracaoHoras); ?> horas</p>
                            <p><strong>Custo da Mão de Obra:</strong> R$ <?php echo number_format($servico->custoMaoDeObra, 2, ',', '.'); ?></p>
                            
                            <strong>Peças Utilizadas:</strong>
                            <ul>
                                <?php foreach ($servico->produtosUtilizados as $produto): ?>
                                    <li><?php echo htmlspecialchars($produto->nome); ?> - R$ <?php echo number_format($produto->preco, 2, ',', '.'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <p class="total-servico">
                                **Valor Total do Serviço:** R$ <?php echo number_format(calcularTotalServico($servico), 2, ',', '.'); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>