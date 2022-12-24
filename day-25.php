<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-25.txt');

$lineas = explode('
', $input);

$potencias = array();
$potencias[0] = 1;

for($i=1; $i<30; $i++){
    $potencias[$i] = $potencias[$i-1] * 5;
}

$total = 0;

function dameValor($line, $potencias){
    $numero = 0;
    for($j=strlen($line)-1, $i=0; $j>=0; $j--, $i++){
        $pos = $line[$j];
        $actual = 0;
        if(is_numeric($pos)){
            $actual = intval($pos);
        }else{
            if($pos == '-'){
                $actual = -1;
            }else{
                $actual = -2;
            }
        }
        $actual *= $potencias[$i];
        $numero += $actual;
    }
    return $numero;
}
foreach($lineas as $line){
    /// se navega de derecha a izquierda
    // echo "$line => ";
    $numero = dameValor($line, $potencias);
    $total += $numero;
    //  echo $numero."<br>";
}

// echo "<hr>";
$res = "";
$totalFalso = $total;
$tope = 0;
$inicioCola = 0;

$acum = 0;
while($totalFalso > 0){
    $totalFalso += $acum;
    $actual = ($totalFalso) % 5;
    // echo "total: ".($totalFalso)." % 5 = $actual";
    $acum = 0;
    if($actual <= 2){
        $res = $actual.$res;
    }else{
        if($actual == 3){
            $res = '='.$res;
        }else{
            $res = '-'.$res;
        }
        $acum = 1;
        // echo ", Acum +1";
    }
    // echo "===>   ".$res;
    $totalFalso /= 5;
    $totalFalso = intval($totalFalso);
    // echo " sig: $totalFalso";
    // echo "<br>";
}

// echo $total;

if($acum != 0){
    $res = '1'.$res;
}
echo "Parte 1: ".$res;
echo "\nParte 2: =D";

// echo "<br>Conversion: ".dameValor($res, $potencias);