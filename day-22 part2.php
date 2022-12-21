<?php
session_start();
ini_set('max_execution_time', 500);
echo "Inicio\n";

$input = file_get_contents('inputs/day-22.txt');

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
$region = array();
$reg = 1;
$tamano = 50;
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
                if(($mapa[$i][$j] == '.' || $mapa[$i][$j] == '#') && !isset($region[$i][$j])){
                    for($ii = 0; $ii<$tamano; $ii++){
                        for($jj=0; $jj<$tamano; $jj++){
                            $region[$ii+$i][$jj+$j] = $reg;
                        }
                    }
                    $reg++;
                }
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
    for($i=0; $i<210; $i++){
        echo "<tr>";
        for($j=0; $j<150; $j++){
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
foreach($instrucciones as $kk=>$v){
    if(isset($v['avanza'])){
        for($i=0; $i<$v['avanza']; $i++){
            $next = $inicio;
            $next[0] += $mov[$direccion][0];
            $next[1] += $mov[$direccion][1];
            if(!isset($mapa[$next[0]][$next[1]]) || $mapa[$next[0]][$next[1]] == ' '){
                $next[0] -= $mov[$direccion][0];
                $next[1] -= $mov[$direccion][1];
                $dirOld = $direccion;
                /// intentamos dar la vuelta en direccion opuesta hasta encontrar hueco
                if($direccion == 0){ /// nos movemos a la derecha
                    $aux = $next;
                    if($region[$inicio[0]][$inicio[1]] == 2){ //  OKEY al 5
                        $next[0] = (49 - ($aux[0]%50)) + 100;
                        $next[1] = ($aux[1] % 50) + 50;
                        $direccion = 2;
                    }
                    if($region[$inicio[0]][$inicio[1]] == 5){ /// OKEY al 2
                        $next[0] = (49 - ($aux[0]%50)) + 0;
                        $next[1] = ($aux[1] % 50) + 100;
                        $direccion = 2;
                    }
                    if($region[$inicio[0]][$inicio[1]] == 3){ /// OKEY al 2
                        $next[0] = ($aux[1] % 50) + 0;
                        $next[1] = ($aux[0] % 50) + 100;
                        $direccion = 3;
                    }
                    if($region[$inicio[0]][$inicio[1]] == 6){ /// OKEY al 5
                        $next[0] = ($aux[1] % 50) + 100;
                        $next[1] = ($aux[0] % 50) + 50;
                        $direccion = 3;
                    }
                }else if($direccion == 2){ /// nos movemos a la izquierda
                    $aux = $next;
                    if($region[$inicio[0]][$inicio[1]] == 1){ /// OKEY al 4
                        $next[0] = (49 - ($aux[0]%50)) + 100;
                        $next[1] = ($aux[1] % 50) + 0;
                        $direccion = 0;
                    }
                    if($region[$inicio[0]][$inicio[1]] == 4){ /// OKEY al 1
                        $next[0] = (49 - ($aux[0]%50)) + 0;
                        $next[1] = ($aux[1] % 50) + 50;
                        $direccion = 0;
                    }
                    
                    if($region[$inicio[0]][$inicio[1]] == 3){ /// OKEY al 4
                        $next[0] = ($aux[1] % 50) + 100;
                        $next[1] = ($aux[0] % 50) + 0;
                        $direccion = 1;
                    }
                    if($region[$inicio[0]][$inicio[1]] == 6){ /// OKEY! al 1
                        $next[0] = ($aux[1] % 50) + 0;
                        $next[1] = ($aux[0] % 50) + 50;
                        $direccion = 1;//
                    }
                } else if($direccion == 1){ /// nos movemos a abajo
                    $aux = $next;
                    if($region[$inicio[0]][$inicio[1]] == 2){ /// al 3
                        $next[0] = ($aux[1] % 50) + 50;
                        $next[1] = ($aux[0] % 50) + 50;
                        $direccion = 2;
                    }
                    
                    if($region[$inicio[0]][$inicio[1]] == 5){ /// OKEY al 6
                        $next[0] = ($aux[1] % 50) + 150;
                        $next[1] = ($aux[0] % 50) + 0;
                        $direccion = 2;
                    }
                    
                    if($region[$inicio[0]][$inicio[1]] == 6){ /// OKEY al 2
                        $next[0] = (49 - ($aux[0] % 50)) + 0;
                        $next[1] = ($aux[1] % 50) + 100;
                        $direccion = 1;
                    }
                } else if($direccion == 3){ /// nos movemos a arriba
                    $aux = $next;
                    if($region[$inicio[0]][$inicio[1]] == 1){ // OKEY! al 6
                        $next[0] = ($aux[1] % 50) + 150;
                        $next[1] = ($aux[0] % 50) + 0;
                        $direccion = 0;
                    }
                    
                    if($region[$inicio[0]][$inicio[1]] == 2){ // OKEY! al 6
                        $next[0] = (49 - ($aux[0] % 50)) + 150;
                        $next[1] = ($aux[1] % 50);
                        $direccion = 3;////?
                    }
                    
                    if($region[$inicio[0]][$inicio[1]] == 4){ // al 3
                        $next[0] = ($aux[1] % 50) + 50;
                        $next[1] = ($aux[0] % 50) + 50;
                        $direccion = 0;
                    }
                    if($kk +1 == count($instrucciones)){
                        echo "Si, es la instruccion final: $v, tenemos la direccion anterior $dirOld y ahora es $direccion";
                    }
                }
                if($mapa[$next[0]][$next[1]] == '#'){
                    /// esto no va a prosperar
                    $direccion = $dirOld;
                    break;
                }
                
                    
                if($direccion == 0){ /// nos movemos a la derecha, la respuesta estará en la misma fila 
                    for($j=0; $j<count($mapa[$next[0]]); $j++){
                        if(!isset($mapa[$next[0]][$j]) || $mapa[$next[0]][$j] == ' '){
                            continue;
                        }
                        if($mapa[$next[0]][$j] != '#'){ /// le dimos la vuelta
                            $next[1] = $j;
                            $inicio = $next;
                            $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            //$direccion = $dirOld;
                            break; /// no puedo pasar
                        }
                    }
                }
                if($direccion == 2){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=count($mapa[$next[0]])-1; $j>=0; $j--){
                        if(!isset($mapa[$next[0]][$j]) || $mapa[$next[0]][$j] == ' '){
                            continue;
                        }
                        if($mapa[$next[0]][$j] != '#'){ /// le dimos la vuelta
                            $next[1] = $j;
                            $inicio = $next;
                            $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            //$direccion = $dirOld;
                            break; /// no puedo pasar
                        }
                    }
                }
                if($direccion == 1){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=0; $j<$alto; $j++){
                        if(!isset($mapa[$j][$next[1]]) || $mapa[$j][$next[1]] == ' '){
                            continue;
                        }
                        if($mapa[$j][$next[1]] != '#'){ /// le dimos la vuelta
                            $next[0] = $j;
                            $inicio = $next;
                            $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            //$direccion = $dirOld;
                            break; /// no puedo pasar
                        }
                    }
                }
                if($direccion == 3){ /// nos movemos a la derecha, la respuesta estará en la misma fila
                    for($j=$alto-1; $j>=0; $j--){
                        if(!isset($mapa[$j][$next[1]]) || $mapa[$j][$next[1]] == ' '){
                            continue;
                        }
                        if($mapa[$j][$next[1]] != '#'){ /// le dimos la vuelta
                            $next[0] = $j;
                            $inicio = $next;
                            $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
                            break;
                        }else{
                            //$direccion = $dirOld;
                            break; /// no puedo pasar
                        }
                    }
                }
                continue;
            }
            if($mapa[$next[0]][$next[1]] == '#'){
                /// no avanzamos porque no se puede
            }else{
                $inicio = $next;
                $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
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
        $mapa[$inicio[0]][$inicio[1]] = $dir[$direccion];
    }
}
$mapa[$inicio[0]][$inicio[1]] = 'F';
// imprimir($mapa);
// imprimir($region);

// print_r($inicio);
// print_r($direccion);
//149230
// echo $dirOld;
$res = ((($inicio[0])+1)*1000) + ((($inicio[1])+1)*4) + $direccion;
echo "Fin\n";
echo "\nParte 2: ".$res;