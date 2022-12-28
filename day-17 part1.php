<?php
session_start();
ini_set('max_execution_time', 5000);

$input = file_get_contents('inputs/day-17.txt');

$roca = array(
    0 => array(
        [0, 0],
        [1, 0],
        [2, 0],
        [3, 0]
    ),
    1 => array(
        [1, 0],
        [0, 1],
        [1, 1],
        [1, 2],
        [2, 1]
    ),
    2 => array(
        [0, 0],
        [1, 0],
        [2, 0],
        [2, 1],
        [2, 2]
    ),
    3 => array(
        [0, 0],
        [0, 1],
        [0, 2],
        [0, 3]
    ),
    4 => array(
        [0, 0],
        [1, 0],
        [0, 1],
        [1, 1]
    )
);
function imprimir($mapa){
    echo "<hr>Mapa<br><table>";
    for($i=20; $i>=0; $i--){
        echo "<tr>";
        for($j=0; $j<7; $j++){
            echo "<td style='text-align:center'>";
            if(isset($mapa[$i][$j]))
                echo $mapa[$i][$j];
            else
                echo '.';
            echo "</td>";
        }
        echo "</tr>";
    }   
    echo "</table>";
}

function sePuedeDibujarEnMapa($mapa, $origenRoca, $rocaActual){

    if($origenRoca[0]< 0)
        return -2;
    foreach($rocaActual as $r){
        if($origenRoca[0] + $r[0] >= 7)
            return -2;
        if($origenRoca[1] + $r[1] < 0)
            return -2;
        if(isset($mapa[$origenRoca[1] + $r[1]][$origenRoca[0] + $r[0]]) && $mapa[$origenRoca[1] + $r[1]][$origenRoca[0] + $r[0]] == '#'){
            return -1; /// no se puede dibujar mapa porque hay otra piedra
        }
    }
    return 1;
}
function dibujaMapa($mapa, $origenRoca, $rocaActual, $buena = false){
    foreach($rocaActual as $r){
        $mapa[$origenRoca[1] + $r[1]][$origenRoca[0] + $r[0]] = $buena ? '#' : '@';
    }
    return $mapa;
}

// print_r($roca);
$masAlta = 0;
$nuevaRoca = true;
$cuentaRoca = 0;
$origenRoca = [0, 0];
$mapa = array();
for($j=0; $j<7; $j++){
    for($i=0; $i<7; $i++){
        $mapa[$j][$i] = '.';
    }
}
// imprimir($mapa);
$cuantasRocas = 0;
$iteracion = 0;
$tipoRoca = 0;
$alturaAnterior = 0;
$mapeo = array();
while($cuantasRocas < 2022 ){
for($i=0; $i<strlen($input) && $cuantasRocas < 2022; $i++){
    if($nuevaRoca){
        //  echo "nueva roca altura $masAlta----<br>";
        // $cuantasRocas++;
        $nuevaRoca = false;
        $tipoRoca = $cuentaRoca;
        $rocaActual = $roca[$cuentaRoca++];
        $cuentaRoca %= 5;
        $origenRoca[0] = 2;
        $origenRoca[1] = $masAlta+3;
        $mapita = dibujaMapa($mapa, $origenRoca, $rocaActual);
        //  imprimir($mapita);
        //  echo "--------";
    }
    if($input[$i] == '>'){ /// derecha
        $origenRoca[0] += 1;
        $mapita = sePuedeDibujarEnMapa($mapa, $origenRoca, $rocaActual);
        if($mapita != 1){ /// no se puede aventar más a la derecha
            $origenRoca[0] -= 1;
        }
    }else{
        $origenRoca[0] -= 1;
        $mapita = sePuedeDibujarEnMapa($mapa, $origenRoca, $rocaActual);
        if($mapita != 1){ /// no se puede aventar más a la izquierda
            $origenRoca[0] += 1;
        }
    }
    /// bajamos 1 unidad
    $origenRoca[1] -= 1;
    $mapita = sePuedeDibujarEnMapa($mapa, $origenRoca, $rocaActual);
    if($mapita != 1){ // se salio pero es caca esta posicion
        $origenRoca[1] += 1;
    }
    // echo "mapita: $mapita";
    if($mapita == 1){
        // print_r($origenRoca);
        // $mapita = dibujaMapa($mapa, $origenRoca, $rocaActual);
        // imprimir($mapita);
    }else{
        // echo "se aterriza. ($i) $mapita..";
        // print_r($origenRoca);
        $cuantasRocas++;
        // echo $i."<br>";
        $mapa = dibujaMapa($mapa, $origenRoca, $rocaActual, true);
        $alturaAnterior = $masAlta;
        foreach($rocaActual as $r){
            $pieza = $r[1] + $origenRoca[1] + 1;
            $masAlta = max($pieza, $masAlta);
        }
        if(isset($mapeo[$i][$tipoRoca])){
            // echo "comparando... ".($masAlta - $alturaAnterior)." == ".$mapeo[$i][$tipoRoca];
        }else{
            $mapeo[$i][$tipoRoca] = $masAlta - $alturaAnterior;
        }
        // if($cuantasRocas > 100000)
        // echo $masAlta."<br>";
        // imprimir($mapa);
        $nuevaRoca = true;
    }
    $iteracion++;
}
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

echo "Parte 1: ". $masAlta;

