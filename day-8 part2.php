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
$mapa = array();
$visitados = array();
$x = 0;
$y = 0;
foreach($lineas as $j=>$arr){
    $mapa[$j] = array();
    $visitados[$j] = array();
    for($i=0; $i<strlen($arr); $i++){
        $mapa[$j][] = $arr[$i];
        $visitados[$j][] = 1; ///0
        $x = $x > $i ? $x : $i;
    }
    $y = $y > $j ? $y : $j;
}

for($i=1; $i<$y; $i++){
    for($j=1; $j<$x; $j++){
        //echo  "<hr>";
        $inicial = $mapa[$i][$j]; /// se valora desde aqui hacia arriba
        //echo  "El ";
        //echo  $mapa[$i][$j] . "($i,$j) ";
        //echo  " ve a: ";
            /// por filas
            $vistas = 0;
            for($jj=$j+1; $jj<=$x; $jj++){
                //echo  $mapa[$i][$jj] . "($i,$jj) ";
                if($mapa[$i][$jj] < $inicial){
                    $vistas++;
                }else{
                    $vistas++;
                    break;
                }
            }
            //echo  "--";
            $visitados[$i][$j] *= $vistas;
            $vistas = 0;
            for($jj=$j-1; $jj>=0; $jj--){
                //echo  $mapa[$i][$jj] . "($i,$jj) ";
                if($mapa[$i][$jj] < $inicial){
                    $vistas++;
                }else{
                    $vistas++;
                    break;
                }
            }
            $visitados[$i][$j] *= $vistas;
        //echo  "--";
        //echo  "cambio de orden<br>";
        //echo  "--";
            $vistas = 0;
            for($ii=$i+1; $ii<=$y; $ii++){
                //echo  $mapa[$ii][$j] . "($ii,$j) ";
                if($mapa[$ii][$j] < $inicial){
                    $vistas++;
                }else{
                    $vistas++;
                    break;
                }
            }
            //echo  "--";
            $visitados[$i][$j] *= $vistas;
            $vistas = 0;
            for($ii=$i-1; $ii>=0; $ii--){
                //echo  $mapa[$ii][$j] . "($ii,$j) ";
                if($mapa[$ii][$j] < $inicial){
                    $vistas++;
                }else{
                    $vistas++;
                    break;
                }
            }
            $visitados[$i][$j] *= $vistas;
            $vistas = 0;
    }
}
// echo "<br>";

$total = 0;
for($i=0; $i<=$y; $i++){
    for($j=0; $j<=$x; $j++){
        $total = max($total, $visitados[$i][$j]);
    }
}
echo "Parte 2: ".$total;
