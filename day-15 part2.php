<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-15.txt');

$lineas = explode('
', $input);
$total = 0;

function distancia($a, $b){
    return ( abs($a[0] - $b[0]) + abs($a[1] - $b[1]) );
}
$mapa = array();
$sensores = array();
$balizas = array();

$ancho_min = 10000000;
$ancho_max = -10000000;

foreach($lineas as $line){
    // echo "<hr>$line<br>---<br>";
    $sensor = explode(": ", $line);
    $baliza = explode(" at ", $sensor[1])[1];
    $sensor = explode(" at ", $sensor[0])[1];
    // echo "Baliza: ".json_encode($baliza)."<br>";
    // echo "Sensor: ".json_encode($sensor)."<br>";
    $pos_baliza = str_replace("y=", "", str_replace("x=", "", $baliza));
    $pos_baliza = explode(", ", $pos_baliza);
    $pos_sensor = str_replace("y=", "", str_replace("x=", "", $sensor));
    $pos_sensor = explode(", ", $pos_sensor);

    // echo "Baliza: ".json_encode($pos_baliza)."<br>";
    // echo "Sensor: ".json_encode($pos_sensor)."<br>";
    $combustible = distancia($pos_sensor, $pos_baliza);
    $sensores[] = array("pos" => $pos_sensor, 'c' => $combustible);
    $balizas[] = array("pos" => $pos_baliza);
    
    $izq = $pos_sensor[0] - $combustible;
    $der = $pos_sensor[0] + $combustible;
    $ancho_min = min($ancho_min, $izq);
    $ancho_max = max($ancho_max, $der);
}

$min = 0;
$max = 0;

for($fila=0; $fila<=4000000; $fila++){
    $primerVacio = 0;
    $minimos = array();
    $maximos = array();
    foreach($sensores as $s){
        $diff = $s['c'] - abs($s["pos"][1] - $fila); /// cruza con iman
        if($diff>0){ /// llega con energia al punto central
            $minimos[] = $s["pos"][0] - $diff;
            $maximos[] = $s["pos"][0] + $diff;
        }
    }
    array_multisort($minimos, $maximos);
    $total = 0;
    $izq = 99999999999;
    $der = -1111111;
    // print_r($minimos);
    // print_r($maximos);
    foreach($minimos as $i=>$min){
        if($i == 0){
            $total += abs($minimos[$i] - $maximos[$i]);
            $izq = $minimos[$i];
            $der = $maximos[$i];
            // echo "primer rango<br>";
        }else{
            /// el siguiente se compara con el anterior, vamos a comprobar que no nos saltemos nada primero 
            
            if($der+1 < $minimos[$i]){ /// hay un espacio en blanco, la izquierda se recorre
                $izq = $minimos[$i];
                $der = $maximos[$i];
                $total += abs($minimos[$i] - $maximos[$i]); /// se suma todo el rango porque es nuevo
                echo "Parte 2: ".($fila+($minimos[$i]-1)*4000000);
                exit();
            }else{
                /// si esta incluido, sumemos desde el min o max más grande hasta el final
                $derNuevo = max($der, $maximos[$i]);
                if($derNuevo > $der){ /// con cambios
                    $total += ($derNuevo - $der);
                    $der = $derNuevo;
                }
                // echo "Se reestablece<br>";
            }
            // echo "Derecha[$der]";
        }
        // echo "<br>----total: $total<br>";
    }
}


