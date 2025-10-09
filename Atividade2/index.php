<?php

$nomePeca = "Camiseta";
$tamanho = "M";

switch (strtolower($nomePeca)) {
    case "camiseta":
        $precoBase = 50;
        break;
case "calça":
 case "calca":
        $precoBase = 120;
       break;
 case "jaqueta":
        $precoBase = 200;
        break;
 default:
        $precoBase = 80;
}

if (strtoupper($tamanho) == "G") {
    $precoBase *= 1.10; // aumento de 10%
}

echo "1) Preço da Roupa";
echo "A peça \"$nomePeca\" tamanho " . strtoupper($tamanho) . " custa R$ " . number_format($precoBase, 2, ',', '.') . "<br>";


//2
echo "2) Média dos Alunos";

$notasAlunos = [
    [7.0, 6.5, 8.0, 5.5],
 [4.0, 5.0, 6.0, 5.5],
    [9.0, 8.5, 7.5, 9.5],
    [6.0, 5.5, 6.5, 6.0]
];

foreach ($notasAlunos as $indice => $notas) {
    $media = array_sum($notas) / count($notas);
    $situacao = $media >= 6 ? "aprovado" : "reprovado";
    echo "aluno " . ($indice + 1) . ": media = " . number_format($media, 2, ',', '.') . " → $situacao<br>";
}

//3
echo "3) Soma dos Pares (1 a 50)";

$pares = [];
$i = 1;
$soma = 0;

while ($i <= 50) {
    if ($i % 2 == 0) {
        $pares[] = $i;
        $soma += $i;
    }
    $i++;
}

echo "pares: " . implode(", ", $pares) . "<br>";
echo "soma dos pares: $soma<br>";

//4
echo "4) Caixa Eletrônico";

$valorSaque = 260;
$cedula = 20;

switch ($cedula) {
    case 20:
    case 50:
    case 100:
        break;
    default:
        echo "Opção invalida de cédula.<br>";
        return;
}

if ($valorSaque % $cedula != 0) {
    echo "O valor de R$ $valorSaque não é múltiplo de R$ $cedula.<br>";
} else {
    $qtdNotas = 0;
    while ($valorSaque > 0) {
        $valorSaque -= $cedula;
        $qtdNotas++;
    }
    echo "saque realizado com $qtdNotas nota(s) de R$ $cedula.<br>";
}

//5
echo "5) Carrinho de Compras";

$carrinho = [
    ["produto" => "Arroz 5kg", "preco" => 27.90],
    ["produto" => "Feijão 1kg", "preco" => 8.50],
    ["produto" => "Café 500g", "preco" => 16.20],
    ["produto" => "Leite 1L", "preco" => 4.99],
];

$total = 0;
foreach ($carrinho as $item) {
    echo "- " . str_pad($item["produto"], 20, ".") . " R$ " . number_format($item["preco"], 2, ',', '.') . "<br>";
    $total += $item["preco"];
}
echo str_repeat("-", 35) . "<br>";
echo "TOTAL: R$ " . number_format($total, 2, ',', '.') . "<br>";

//6
echo "6) aumento Salarial";

$salarios = [1500, 1980, 2000, 2450, 3200, 1800];

foreach ($salarios as $salario) {
    if ($salario < 2000) {
        $novo = $salario * 1.10;
    } else {
        $novo = $salario;
    }
    echo "R$ " . number_format($salario, 2, ',', '.') . " → R$ " . number_format($novo, 2, ',', '.') . "<br>";
}
?>
