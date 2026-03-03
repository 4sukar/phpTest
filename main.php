<?php 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cargo = $_POST["cargo"];
    $salario = $_POST["salario"];

    // Validações
    if ($nome == "") {
        echo "Valdemort <br>";
    }
    else if ($cargo == "") {
        echo "Vagabundo/a <br>";
    }
    else if ($salario <= 0) {
        echo "Pobre kk <br>";
    }
    else {

        // Tributos (usando ponto e não vírgula)
        $inss = $salario * 0.09;
        $irrf = $salario * 0.075;
        $vt = $salario * 0.06;

        $totalDescontos = $inss + $irrf + $vt;
        $salarioLiquido = $salario - $totalDescontos;

        // Benefício por cargo
        if ($cargo == 1) {
            $beneficio = $salario * 0.3;
        }
        elseif ($cargo == 2) {
            $beneficio = $salario * 0.2;
        }
        elseif ($cargo == 3){
            $beneficio = $salario * 0.1;
        }
        else{
             $beneficio = $salario * 1;
        }

        $salarioFinal = $salarioLiquido + $beneficio;

        // Saída
        echo "Seu nome é " . $nome . "<br>";
        echo "Seu cargo é " . $cargo . "<br>";
        echo "Seu salário bruto é R$ " . number_format($salario, 2, ',', '.') . "<br><br>";

        echo "INSS: R$ " . number_format($inss, 2, ',', '.') . "<br>";
        echo "IRRF: R$ " . number_format($irrf, 2, ',', '.') . "<br>";
        echo "Vale Transporte: R$ " . number_format($vt, 2, ',', '.') . "<br><br>";

        echo "Salário líquido sem benefícios: R$ " . number_format($salarioLiquido, 2, ',', '.') . "<br>";
        echo "Benefício: R$ " . number_format($beneficio, 2, ',', '.') . "<br>";
        echo "Salário final: R$ " . number_format($salarioFinal, 2, ',', '.') . "<br>";
    }
}

?>