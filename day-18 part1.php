<?php
session_start();
ini_set('max_execution_time', 5000);
$puntos = file_get_contents('inputs/day-18.txt');
$puntos2 = "2,2,2
1,2,2
3,2,2
2,1,2
2,3,2
2,2,1
2,2,3
2,2,4
2,2,6
1,2,5
3,2,5
2,1,5
2,3,5"; /// R = 64

$puntsos = "1,1,1
2,1,1";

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
foreach($input as $i=>$line){
    // echo ($i+1)." = $line<br>";
    $punto = explode(",", $line);
    $mapa[$punto[0]][$punto[1]][$punto[2]] = ($i+1);
    $todosPuntos[] = $punto;
}

$visitTocados = array();
$total = 0;
foreach($todosPuntos as $indice_punto => $punto){
    /// se checan todos los posibles puntos de contacto
    $contactos = 0;
    foreach($matAdj as $mov){
        $nuevo = $punto;
        for($i=0; $i<3; $i++){
            $nuevo[$i] += $mov[$i];
        }
        // echo json_encode($nuevo) ;//. " con ".json_encode;
        if(isset($mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]])){
            // if(!isset($visitTocados[$indice_punto+1][$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]])){
                
                // echo "tocan: ".($indice_punto+1)." con ".$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]."<br>";
                // $visitTocados[$indice_punto+1][$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]] = true;
                // $visitTocados[$mapa[$nuevo[0]][$nuevo[1]][$nuevo[2]]][$indice_punto+1] = true;
                $contactos++;
            // }
        }
    }
    $total += (6 - $contactos);
    // echo "el ".($indice_punto+1)." tiene $contactos<br>";
}



        // ksort($mapeo);
// foreach($mapeo as $roca=>$i){
//     echo "roca tipo: $rocaActual.$id: ".implode(', ', $i);
//     echo "<br>";
// }
// imprimir($mapa);
// echo sizeof($mapa);

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

echo "Parte 1: ". $total;

