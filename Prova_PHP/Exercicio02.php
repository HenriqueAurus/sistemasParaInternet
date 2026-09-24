<?php

echo "=====================================================\n";
echo "=                    Calculadora                    =\n";
echo "=====================================================\n\n";

$numero1 =  readline("Informe o primeiro número da operação:  ");
$numero2 =  readline("Informe o segundo número da operação :  ");


if ($numero2 == 0) {

    echo "\nSeu segundo número é 0, então divisão não rola!\n";
    
    echo "1 - Adição \n";
    echo "2 - Subtração \n";
    echo "3 - Multiplicação \n";
    
    $opc = readline("Escolha uma opção de 1 - 3: ");

    switch ($opc) {
        case "1":

            $numero3 = $numero1 + $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;

        case "2":

            $numero3 = $numero1 - $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;

        case "3":

            $numero3 = $numero1 * $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;
            
        default:
            echo "Valor troll!\n";
    }
}
else {

    echo "\n1 - Adição \n";
    echo "2 - Subtração \n";
    echo "3 - Multiplicação \n";
    echo "4 - Divisão \n";
    
    $opc = readline("Escolha uma opção de 1 - 4: ");

    switch ($opc) {
        case "1":
            $numero3 = $numero1 + $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;

        case "2":
            $numero3 = $numero1 - $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;

        case "3":
            $numero3 = $numero1 * $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;

        case "4":

            $numero3 = $numero1 / $numero2;
            echo "Resultado: " . $numero3 . "\n";
            break;
            
        default:
            echo "Valor troll!\n";
    }
}
?>
