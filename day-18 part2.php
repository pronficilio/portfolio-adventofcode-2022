<?php
session_start();
ini_set('max_execution_time', 5000);

$puntos = file_get_contents('inputs/day-18.txt');

$matAdj = [
    [0, 0, 1],
    [0, 0, -1],
    [0, 1, 0],
    [0, -1, 0],
    [1, 0, 0],
    [-1, 0, 0]
];

$input = explode('
', $puntos);

$todosPuntos = array();
$mapa = array();
$visitTocados = array();
foreach($input as $i=>$line){
    // echo ($i+1)." = $line<br>";
    $punto = explode(",", $line);
    $mapa[$punto[0]][$punto[1]][$punto[2]] = ($i+1);
    $visitTocados[$punto[0]][$punto[1]][$punto[2]] = 666;
    $todosPuntos[] = $punto;
}
$total = 0;
foreach($todosPuntos as $indice_punto => $punto){
    /// se checan todos los posibles puntos de contacto
    // echo "<hr>El ".($indice_punto+1). " ".implode(", ", $punto)."<br>";
    $contactos = 0;
    foreach($matAdj as $mov){
        $nuevo = $punto;
        for($i=0; $i<3; $i++){
            $nuevo[$i] += $mov[$i];
        }
        // echo json_encode($nuevo) ;//. " con ".json_encode;
        if(!isset($visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]])){
            $visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]] = 1;
            // $total++;
            // echo "tocan: ".($indice_punto+1)." con ".$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]."<br>";
        }else{
            $visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]]++;
            if($visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]] == 4){
                // echo "es un hueco inaccesible... pero podría ser una cueva ojo";
            }
        }
        // if(isset($mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]])){
        //     $contactos++;
        // }
        
        if(isset($mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]])){
            // if(!isset($visitTocados[$indice_punto+1][$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]])){
                // echo json_encode($nuevo) ;//. " con ".json_encode;
                // echo "tocan: ".($indice_punto+1)." con ".$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]."<br>";
                // $visitTocados[$indice_punto+1][$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]] = true;
                // $visitTocados[$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]][$indice_punto+1] = true;
                $contactos++;
            // }
        }
    }
    $total += (6 - $contactos);
    // echo "el ".($indice_punto+1)." tiene ".(6-$contactos)."<br>";
}
// echo $total."<hr>";
$pila = array();
$tope = 0;
// $pila[$tope++] = [-1, -1, -1];
$pila[$tope++] = [50, 50, 50];
$nuevoTotal = 0;
$restante = 60;
while($tope != 0){
    $actual = $pila[--$tope];
    foreach($matAdj as $i=>$mov){
        // if($i > 5) continue;
        $nuevo = $actual;
        for($i=0; $i<3; $i++){
            $nuevo[$i] += $mov[$i];
        }
        if($nuevo[0] < -15 || $nuevo[1] < -15 || $nuevo[2] < -15 ||
            $nuevo[0] > 60 || $nuevo[1] > 60 || $nuevo[2] > 60){
            continue;
        }
        
        if(isset($visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]])){
            if($visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]] >0){    
                $nuevoTotal += $visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]];
                // echo "<br>".implode(", ",$nuevo) . " toca a -> ".$visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]];
                //$pila[$tope++] = $nuevo;   
            }
            if($visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]] >= 666){
                echo "WTF!!";
            }
            $visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]] = -1;
        }else{
            $visitTocados[$nuevo[0]][$nuevo[1]][$nuevo[2]] = -1;
            $pila[$tope++] = $nuevo;
        }
    }
}


foreach($visitTocados as $z=>$zz){
    foreach($zz as $x=>$xx){
        foreach($xx as $y => $yy){
            if($yy >= 4 && $yy <= 4 || $yy == 1){
                // echo $yy." ";
                $restante ++;
            }
        }
        // echo "<br>";
    }
    // echo "<br>";
}


// echo "restante: $restante";
        // ksort($mapeo);
// foreach($mapeo as $roca=>$i){
//     echo "roca tipo: $rocaActual.$id: ".implode(', ', $i);
//     echo "<br>";
// }
// imprimir($mapa);
// echo sizeof($mapa);

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

echo "Parte 2: ".($nuevoTotal + $restante);

