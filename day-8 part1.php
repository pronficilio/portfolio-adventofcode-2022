<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-8.txt');
// $input="30373
// 25512
// 65332
// 33549
// 35390";

$lineas = explode('
', $input);
// echo "Lineas: ".count($lineas)."<br>";

$mapa = array();
$visitados = array();
$x = 0;
$y = 0;
foreach($lineas as $j=>$arr){
    // echo "$arr: ";
    $mapa[$j] = array();
    $visitados[$j] = array();
    for($i=0; $i<strlen($arr); $i++){
        $mapa[$j][] = $arr[$i];
        $visitados[$j][] = 0;
        $x = $x > $i ? $x : $i;
    }
    $y = $y > $j ? $y : $j;
    // echo "<br>";
}
for($i=0; $i<=$y; $i++){
    /// por filas
    $inicial = -1;
    for($j=0; $j<=$x; $j++){
        if($mapa[$i][$j] > $inicial){
            $inicial = max($mapa[$i][$j], $inicial);
            $visitados[$i][$j] = 1;
        }
    }
    $inicial = -1;
    for($j=$x; $j>=0; $j--){
        if($mapa[$i][$j] > $inicial){
            $inicial = max($mapa[$i][$j], $inicial);
            $visitados[$i][$j] = 1;
        }
    }
}

for($j=0; $j<=$x; $j++){
    /// por filas
    $inicial = -1;
    for($i=0; $i<=$y; $i++){
        if($mapa[$i][$j] > $inicial){
            $inicial = max($mapa[$i][$j], $inicial);
            $visitados[$i][$j] = 1;
        }
    }
    $inicial = -1;
    for($i=$y; $i>=0; $i--){
        if($mapa[$i][$j] > $inicial){
            $inicial = max($mapa[$i][$j], $inicial);
            $visitados[$i][$j] = 1;
        }
    }
}

// echo "<br>";

$total = 0;
for($i=0; $i<=$y; $i++){
    for($j=0; $j<=$x; $j++){
        // echo  ($visitados[$i][$j])." ";
        $total = $total + $visitados[$i][$j];
    }
    // echo  "\n";
}

// echo "<pre>".json_encode($lineas)."</pre>";
// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";
// echo "<br>ya";
echo "Parte 1: ".$total;
