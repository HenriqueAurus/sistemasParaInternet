<?php

function identifica()
{
    $usuario = readline("Informe seu nome: ");
    $data = readline("Informe a data : ");

    return [
        'nome' => $usuario,
        'data' => $data
    ];
}

function cadastrarColheitas(): array
{
    $colheitas = [];

    $quantidade = (int) readline("Quantas colheitas deseja cadastrar? ");

    for ($i = 1; $i <= $quantidade; $i++) {
        echo "\nColheita" . $i . "\n";

        $cultura = readline("Nome da cultura: ");
        $qtdP = (float) readline("Quantidade produzida em kg: ");
        $vKg = (float) readline("Valor estimado de venda por kg: ");

        if ($qtdP <= 0 || $vKg <= 0) {
            echo "Registro troll zé, vamo tá iguinorando.\n";
            continue;
        }

        $colheitas[] = [
            'cultura' => $cultura,
            'quantidade_kg' => $qtdP,
            'valor_kg' => $vKg,
            'valor_total' => $qtdP * $vKg
        ];
    }

    return $colheitas;
}

function classificarProducao(float $valorTotal): string
{
    if ($valorTotal < 5000) {
        return "Produção mixuruca";
    } elseif ($valorTotal <= 19999.99) {
        return "Produção decente";
    } else {
        return "Produção de respeito zé";
    }
}

function exibirRelatorio(array $dados, array $colheitas): void
{
    echo "\nRelatório das Colheitas\n";

    $quantidadeTotalKg = 0;
    $valorTotalGeral = 0;

    foreach ($colheitas as $index => $colheita) {
        $codigoColheita = "código" . rand(1000, 9999);
        $numero = $index + 1;
        echo "Colheita $numero:\n";
        echo "  Cultura .............: " . $colheita['cultura'] . "\n";
        echo "  Código da colheita ..........: $codigoColheita\n";
        echo "  Quantidade (kg) .....: " . number_format($colheita['quantidade_kg'], 2, ',', '.') . "\n";
        echo "  Valor por kg (R\$) ...: " . number_format($colheita['valor_kg'], 2, ',', '.') . "\n";
        echo "  Valor total (R\$) ....: " . number_format($colheita['valor_total'], 2, ',', '.') . "\n\n";

        $quantidadeTotalKg += $colheita['quantidade_kg'];
        $valorTotalGeral += $colheita['valor_total'];
    }

    $codigoColheita = "código" . rand(1000, 9999);
    $classificacao = classificarProducao($valorTotalGeral);

    echo "Resumo Geral\n";
    
    echo "  Data .........................: " . $dados['data'] . "\n";
    echo "  Responsável ..................: " . $dados['nome'] . "\n";
    echo "  Culturas válidas .............: " . count($colheitas) . "\n";
    echo "  Quantidade total (kg) ........: " . number_format($quantidadeTotalKg, 2, ',', '.') . "\n";
    echo "  Valor total estimado (R\$) ....: " . number_format($valorTotalGeral, 2, ',', '.') . "\n";
    echo "  Classificação ................: $classificacao\n";
}

function main(): void
{
echo "======================================================\n";
echo "=                    Colheita feliz                   =\n";
echo "======================================================\n\n";

    $dados = identifica();
    echo "\nUsuário: " . $dados['nome'] . "\n";
    echo "Data    : " . $dados['data'] . "\n";

    $colheitas = cadastrarColheitas();

    exibirRelatorio($dados, $colheitas);
}

main();