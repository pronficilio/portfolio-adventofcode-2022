<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-10.txt');
// $input = "noop
// addx 3
// addx -5";

$lineas = explode('
', $input);

$mapa = array();
$total = 0;
$x = 1;
$ciclos = 1;
$donde = array(20, 60, 100, 140, 180, 220);
foreach($donde as $j=>$d){
    for($i=0; $i<40; $i++)
        $mapa[] = 0;
    /*for($i=0; $i<40; $i++)
        $mapa[$j][] = 0;*/
}
function imprimir($mapa, $donde){
    echo "Parte 2: \n";
    foreach($mapa as $i=>$e){
        if($i % 40 == 0)
            echo "\n";
        if($e == 0){
            echo ".";
        }else{
            echo "#";
        }
    }
}

$posicion = 0;
foreach($lineas as $kk=>$line){
    //$posicion = intval($ciclo / 40) * 40;

    // echo "<hr>Ciclo: $ciclos<br>";
    if($line == "noop"){
        $ciclos++;
        $d = ($ciclos-2) % 40;
        $diff = abs($d - $x);
        // echo "X: $x, C: $d, diff: $diff, ";
        if($diff <= 1){
            $mapa[$ciclos-2] = 1;
            // echo "ok";
        }
        if(in_array($ciclos, $donde)){
            foreach($donde as $v){
                if($ciclos == $v){
                    $total += ($v*$x);
                    break;
                }
            }
        }
        continue;
    }
    $num = explode(" ", $line);
    $num = intval($num[1]);
    $ciclos++;

    $d = ($ciclos-2) % 40;
    $diff = abs($d - $x);
    // echo "X: $x, C: $d, diff: $diff, ";
    if($diff <= 1){
        $mapa[$ciclos-2] = 1;
        // echo "ok";
    }
    if(in_array($ciclos, $donde)){
        foreach($donde as $v){
            if($ciclos == $v){
                $total += ($v*$x);
                break;
            }
        }
    }
    // echo "<hr>Ciclo: $ciclos<br>";
    
    $ciclos++;
    $d = ($ciclos-2) % 40;
    $diff = abs($d - $x);
    // echo "X: $x, C: $d, diff: $diff, ";
    if($diff <= 1){
        $mapa[$ciclos-2] = 1;
        // echo "ok";
    }
    $x += $num;
    if(in_array($ciclos, $donde)){
        foreach($donde as $v){
            if($ciclos == $v){
                $total += ($v*$x);
                break;
            }
        }
    }
    // echo "X: $x";
}
/*
addx 15
addx -11
addx 6
addx -3*/
echo "Parte 1: $total\n";
imprimir($mapa, $donde);

// echo "<br>Lineas: ".count($lineas)."<br>";
// echo "<pre>".json_encode($lineas)."</pre>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

// echo "<br>ya";
