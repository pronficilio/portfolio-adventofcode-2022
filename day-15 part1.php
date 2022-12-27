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
    $sensores[] = array("pos" => $pos_sensor);
    $balizas[] = array("pos" => $pos_baliza);
    
    $izq = $pos_sensor[0] - distancia($pos_sensor, $pos_baliza);
    $der = $pos_sensor[0] + distancia($pos_sensor, $pos_baliza);
    $ancho_min = min($ancho_min, $izq);
    $ancho_max = max($ancho_max, $der);
}

$interes = [0, 2000000];

for($i=$ancho_min; $i<=$ancho_max; $i++){
    $interes[0] = $i;
    foreach($sensores as $ii=>$s){
        $sensor_punto = distancia($interes, $s['pos']);
        $sensor_baliza = distancia($s['pos'], $balizas[$ii]['pos']);
        $baliza_punto = distancia($balizas[$ii]['pos'], $interes);
        if($sensor_punto <= $sensor_baliza && $baliza_punto !== 0){
            $total++;
            break;
        }
    }
}
echo "Parte 1: ";
echo $total;
