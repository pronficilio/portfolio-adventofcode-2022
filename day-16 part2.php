<?php
session_start();
ini_set('max_execution_time', 5000);

$input = file_get_contents('inputs/day-16.txt');

// $input = "Valve AA has flow rate=0; tunnels lead to valves DD, II, BB
// Valve BB has flow rate=13; tunnels lead to valves CC, AA
// Valve CC has flow rate=2; tunnels lead to valves DD, BB
// Valve DD has flow rate=20; tunnels lead to valves CC, AA, EE
// Valve EE has flow rate=3; tunnels lead to valves FF, DD
// Valve FF has flow rate=0; tunnels lead to valves EE, GG
// Valve GG has flow rate=0; tunnels lead to valves FF, HH
// Valve HH has flow rate=22; tunnel leads to valve GG
// Valve II has flow rate=0; tunnels lead to valves AA, JJ
// Valve JJ has flow rate=21; tunnel leads to valve II";

$lineas = explode('
', $input);

$total = 0;
$_SESSION['grafo'] = array();
$valvulasPosibles = array();
$_SESSION['distancia'] = array();
$_SESSION['valvulasPosibles'] = array();

foreach($lineas as $line){
    $valve = explode(" ", $line);
    $flow = explode("=", $valve[4])[1];
    $flow = str_replace(';', '', $flow);
    
    if(count(explode("to valves ", $line)) == 1){
        $destinos = explode(", ", explode("to valve ", $line)[1]);
    }else{
        $destinos = explode(", ", explode("to valves ", $line)[1]);
    }

    $_SESSION['grafo'][$valve[1]] = array("rate" => intval($flow), "destinos" => $destinos);
    $_SESSION['valvulasPosibles'][] = $valve[1];
    if(intval($flow) != 0){
        $valvulasPosibles[] = $valve[1];
    }
}

// echo "<pre>";
// print_r($_SESSION['valvulasPosibles']);
// echo "</pre>";

function dameDistancia($origen, $destino){
    if(isset($_SESSION['distancia'][$origen][$destino])){
        return $_SESSION['distancia'][$origen][$destino];
    }else{
        $colita = array();
        $i_colita = 0;
        $visit = array();
        foreach($_SESSION['valvulasPosibles'] as $v){
            if($v != $origen)
                $visit[$v] = false;
            else
                $visit[$v] = true;
        }
        $_SESSION['distancia'][$origen][$origen] = 0;
        $colita[] = array(
            "actual" => $origen,
            "distancia" => 0
        );
        while($i_colita < count($colita)){
            $actual = $colita[$i_colita++];
            if(empty($actual['actual'])) continue;
            foreach($_SESSION['grafo'][$actual['actual']]['destinos'] as $d){
                $nuevo = $actual;
                $nuevo['distancia']++;
                $nuevo['actual'] = $d;
                if($visit[$nuevo['actual']] != true){
                    $visit[$nuevo['actual']] = true;
                    $_SESSION['distancia'][$origen][$nuevo['actual']] = $nuevo['distancia'];
                    if($nuevo['actual'] == $destino){
                        return $nuevo['distancia'];
                    }
                    $colita[] = $nuevo;
                }
            }
        }
    }
}


$caminos = array();
$visitados = array();
$cola = array();
$inicioCola=0;
$tope = 0;

$minutos_max = 26;
$max = 0;
$cola[$tope++] = [
    'camino' => ['AA'],
    'min' => 0,
    'valvulas' => []
];

$memoCaminos = array();
while($inicioCola < $tope){
    $pos_actual = $cola[$inicioCola++];
    $ubicacion = $pos_actual['camino'][count($pos_actual['camino'])-1];

    $presion = 0;
    foreach($pos_actual['valvulas'] as $v){
        $abierta = max($minutos_max - $v['min'], 0);
        $presion += $_SESSION['grafo'][$v['val']]['rate'] * $abierta;
    }
    $max = max($max, $presion);
    $hash = implode('.', $pos_actual['camino']);
    if(isset($memoCaminos[ $hash ])){
        $memoCaminos[ $hash ] = max($presion, $memoCaminos[$hash]);
    }else{
        $memoCaminos[ $hash ] = $presion;
    }

    if($pos_actual['min'] >= $minutos_max || count($pos_actual['camino']) == count($_SESSION['valvulasPosibles']) + 1){
        $presion = 0;
        foreach($pos_actual['valvulas'] as $v){
            $abierta = max($minutos_max - $v['min'], 0);
            $presion += $_SESSION['grafo'][$v['val']]['rate'] * $abierta;
        }
        $max = max($max, $presion);
    }else{
        foreach($valvulasPosibles as $destino){
            $disponible = true;
            if(count($pos_actual['valvulas'])){
                foreach($pos_actual['valvulas'] as $v){
                    if($v['val'] == $destino){
                        $disponible = false;
                    }
                }
            }
            if($disponible){
                $travel_time = dameDistancia($ubicacion, $destino);

                $minutos = $pos_actual['min'] + $travel_time + 1;

                $nuevo = $pos_actual;
                $nuevo['valvulas'][] = [
                    'min' => $minutos,
                    'val' => $destino
                ];
                $nuevo['camino'][] = $destino;
                $nuevo['min'] = $minutos;

                $cola[$tope++] = $nuevo;
                // if($tope > 17){
                //     print_r($pos_actual);
                //     print_r($nuevo);
                //     exit();
                // }
            }
        }
    }
}

// echo "$inicioCola, $tope<br>";
// echo count($memoCaminos);

$realMax = 0;
$i = 0;
$j = 0;
foreach($memoCaminos as $camino=>$value){
    $j = 0;
    foreach($memoCaminos as $camino2=>$value2){
        if($i > $j){
            $j++;
            continue;
        }
        $miCamino = explode(".", $camino);
        $caminoElefante = explode(".", $camino2);
        $interesante = true;
        for($i=1; $i<count($miCamino); $i++){
            if(in_array($miCamino[$i], $caminoElefante)){
                $interesante = false;
            }
        }
        if($interesante){
            $realMax = max($realMax, $value+$value2);
        }
        $j++;
    }
    $i++;
}

echo "Parte 2: $realMax";

// echo "<br>Lineas: ".count($lineas)."<br>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";
