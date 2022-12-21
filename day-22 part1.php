<?php
session_start();
ini_set('max_execution_time', 500);
echo "Inicio\n";

$input = file_get_contents('inputs/day-22.txt');

$inputs = "        ...#
        .#..
        #...
        ....
...#.......#
........#...
..#....#....
..........#.
        ...#....
        .....#..
        .#......
        ......#.

10R5L5R10L4R5L5";

$lineas = explode("
", $input);

$mapa = array();
$esMapa = true;
$inicio = [0, 0];
$direccion = 0;

$mov = [
    [0, 1],
    [1, 0], 
    [0, -1],
    [-1, 0]
];

$dir = [
    '>',
    'v',
    '<',
    '^'
];

$instrucciones = array();
$alto = 0;
foreach($lineas as $i=>$line){
    if(strlen($line) > 0){
        if($esMapa){
            for($j=0; $j<strlen($line); $j++){
                if($i == 0){
                    if($line[$j] == '.' && $inicio[1] == 0){
                        $inicio[0] = $i;
                        $inicio[1] = $j;
                    }
                }
                $mapa[$i][$j] = $line[$j];
            }
            $alto++;
        }else{
            $acum = 0;
            for($j=0; $j<strlen($line); $j++){
                if(is_numeric($line[$j])){
                    $acum *= 10;
                    $acum += intval($line[$j]);
                }else{
                    if($acum != 0){
                        $instrucciones[] = [
                            "avanza" => $acum
                        ];
                    }
                    $instrucciones[] = [
                        "gira" => $line[$j]
                    ];
                    $acum = 0;
                }
            }
            if($acum != 0){
                $instrucciones[] = [
                    "avanza" => $acum
                ];
            }
        }
    }else{
        $esMapa = false;
    }
}
//print_r($instrucciones);

function imprimir($mapa){
    echo "<hr>Mapa<br><table>";
    for($i=0; $i<20; $i++){
        echo "<tr>";
        for($j=0; $j<20; $j++){
            echo "<td style='text-align:center'>";
            if(isset($mapa[$i][$j])){
                echo $mapa[$i][$j];
            }
            echo "</td>";
        }
        echo "</tr>";
    }   
    echo "</table>";
}

// $mapa[$inicio[0]][$inicio[1]] = '>';
foreach($instrucciones as $v){
    if(isset($v['avanza'])){
        for($i=0; $i<$v['avanza']; $i++){
            $next = $inicio;
            $next[0] += $mov[$direccion][0];
            $next[1] += $mov[$direccion][1];
            if(!isset($mapa[$next[0]][$next[1]]) || $mapa[$next[0]][$next[1]] == ' '){
                /// intentamos dar la vuelta en direccion opuesta hasta encontrar hueco
                if($direccion == 0){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=0; $j<count($mapa[$next[0]]); $j++){
                        if(!isset($mapa[$next[0]][$j]) || $mapa[$next[0]][$j] == ' '){
                            continue;
                        }
                        if($mapa[$next[0]][$j] == '.'){ /// le dimos la vuelta
                            $next[1] = $j;
                            $inicio = $next;
                            // $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            break; /// no puedo pasar
                        }
                    }
                }
                if($direccion == 2){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=count($mapa[$next[0]])-1; $j>=0; $j--){
                        if(!isset($mapa[$next[0]][$j]) || $mapa[$next[0]][$j] == ' '){
                            continue;
                        }
                        if($mapa[$next[0]][$j] == '.'){ /// le dimos la vuelta
                            $next[1] = $j;
                            $inicio = $next;
                            // $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            break; /// no puedo pasar
                        }
                    }
                }
                if($direccion == 1){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=0; $j<$alto; $j++){
                        if(!isset($mapa[$j][$next[1]]) || $mapa[$j][$next[1]] == ' '){
                            continue;
                        }
                        if($mapa[$j][$next[1]] == '.'){ /// le dimos la vuelta
                            $next[0] = $j;
                            $inicio = $next;
                            // $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            break; /// no puedo pasar
                        }
                    }
                }
                if($direccion == 3){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=$alto-1; $j>=0; $j--){
                        if(!isset($mapa[$j][$next[1]]) || $mapa[$j][$next[1]] == ' '){
                            continue;
                        }
                        if($mapa[$j][$next[1]] == '.'){ /// le dimos la vuelta
                            $next[0] = $j;
                            $inicio = $next;
                            // $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            break; /// no puedo pasar
                        }
                    }
                }
                continue;
            }
            if($mapa[$next[0]][$next[1]] == '#'){
                /// no avanzamos porque no se puede
            }
            if($mapa[$next[0]][$next[1]] == '.'){
                $inicio = $next;
                // $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
            }
            
        }
    }else{
        if($v["gira"] == 'L'){
            $direccion--;
            if($direccion == -1){
                $direccion = 3;
            }
        }else{
            $direccion++;
            $direccion %= 4;
        }
        // $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
    }
}
// imprimir($mapa);

// print_r($inicio);
// print_r($direccion);
//149230
$res = (($inicio[0]+1)*1000) + (($inicio[1]+1)*4) + $direccion;
echo "Fin\n";
echo "\nParte 1: ".$res;