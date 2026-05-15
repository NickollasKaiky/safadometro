<?php

$dia = $_REQUEST['campo_dia'];
$mes = $_REQUEST['campo_mes'];
$ano = $_REQUEST['campo_ano'];

function somatorio(int $n){
    $somatorio = 0;

    for ($i=1; $i <= $n; $i++) { 
        $somatorio += $i;
    }

    return $somatorio;
}

function somaDigitos(int $numero){
    $soma = 0;

    while ($numero > 0) {
        $digitos = $numero % 10;
        $soma += $digitos;
        $numero = $numero/10;
    }

    return $soma;
}

function safadometro(int $dia, int $mes, int $ano){
    global $anjo;
    global $safadeza;

    $safadeza = somatorio($mes) + somaDigitos($ano) * (50-$dia) / 10;
    $anjo = 100 - $safadeza;

    return "$safadeza% \"não anjo\" <br>
            $anjo% anjo";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado_safadometro</title>
</head>
<body>

    <h2><?php print safadometro($dia, $mes, $ano); ?></h2>
    <a href="index.html">Voltar</a>
    
</body>
</html>
