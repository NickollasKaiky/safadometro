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
    $safadeza = somatorio($mes) + somaDigitos($ano) * (50-$dia) / 10;
    $anjo = 100 - $safadeza;

    return "$safadeza% \"não anjo\" <br>
            $anjo% anjo";
}

print safadometro($dia, $mes, $ano);