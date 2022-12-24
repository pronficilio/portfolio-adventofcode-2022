<?php
session_start();
ini_set('max_execution_time', 500);
//echo "Inicio\n";
$input = file_get_contents('inputs/day-24.txt');
$inpust="#.######
#>>.<^<#
#.<..<<#
#>v.><>#
#<^v^^>#
######.#";
$lineas = explode('
', $input);

$i=1;
$mapa = array();
$viento = array();

$mov = [
    '>' => [0, 1],
    '^' => [-1, 0],
    '<' => [0, -1],
    'v' => [1, 0]
];


function imprimir($mapa, $viento, $n, $m){
    //echo "<hr>Mapa<br><table>";
    //echo "n: $n, m: $m";
        for($ii=1; $ii<=$n; $ii++){
            //echo "<tr>";
            for($jj=1; $jj<=$m; $jj++){
                //echo "<td style='text-align:center'>";
                if(isset($mapa[$ii][$jj]) && !isset($viento[$ii][$jj])){
                    //echo $mapa[$ii][$jj];
                }else{
                    if(count($viento[$ii][$jj]) == 1){
                        //echo $viento[$ii][$jj][0];
                    }else{
                        //echo count($viento[$ii][$jj]);
                    }
                    
                }
                //echo "</td>";
            }
            //echo "</tr>";
        }   
        //echo "</table>";
}

$n = -1;
$m = -1;
$i=0;
foreach($lineas as $line){
    $i++;
    for($j=1; $j<=strlen($line); $j++){
        if($line[$j-1] == '#' || $line[$j-1] == '.'){
            $mapa[$i][$j] = $line[$j-1];
        }else{
            $mapa[$i][$j] = '.';
            $viento[0][$i][$j] = [$line[$j-1]];
        }
    }
    $n = $i;
    $m = strlen($line); // j
}

$inicio = [1, 2];
$fin = [$n, $m-1];
$tope = 0;
$cola[$tope++] = array(
    'pos' => $inicio,
    'min' => 0
);
$inicioCola = 0;
$visitados = array();
$respuesta = -1;
//echo "n: $n, m: $m";
while($inicioCola < $tope){
    $actual = $cola[$inicioCola++];
    if(!isset($viento[$actual['min']+1])){
        /// se genera viento para el minuto min+1
        $minuto = $actual['min'] + 1;
        $viento[$minuto] = array();
        foreach($viento[$actual['min']] as $i=>$fila){
            foreach($fila as $j=>$vientos){
                foreach($vientos as $columna){
                    $act = [$i, $j];
                    $act[0] += $mov[$columna][0];
                    $act[1] += $mov[$columna][1];
                    if($mapa[$act[0]][$act[1]] == '#'){ /// rebota
                        if($columna == '>'){
                            $act[1] = 2;
                        }
                        if($columna == '<'){
                            $act[1] = $m-1;
                        }
                        if($columna == 'v'){
                            $act[0] = 2;
                        }
                        if($columna == '^'){
                            $act[0] = $n-1;
                        }
                    }
                    if(isset($viento[$minuto][$act[0]][$act[1]])){
                        $viento[$minuto][$act[0]][$act[1]][] = $columna;
                    }else{
                        $viento[$minuto][$act[0]][$act[1]] = [$columna];
                    }
                }
            }
        }
        //echo "<h4>Minuto: $minuto</h4>";
        // print_r($viento[$minuto]);
        // imprimir($mapa, $viento[$minuto], $n, $m);
    }
    /// ya que tenemos el siguiente viento, nos movemos nosotros
    $minuto = $actual['min'] + 1;
    foreach($mov as $mo){
        $nuevo = $actual['pos'];
        $nuevo[0] += $mo[0];
        $nuevo[1] += $mo[1];
        if(isset($mapa[$nuevo[0]][$nuevo[1]]) && $mapa[$nuevo[0]][$nuevo[1]] != '#'){
            
            if(!isset($viento[$minuto][$nuevo[0]][$nuevo[1]]) && !isset($visitado[$minuto][$nuevo[0]][$nuevo[1]])){ /// podemos pasar

                if($nuevo[0] == $fin[0] && $nuevo[1] == $fin[1]){
                    $respuesta = $minuto;
                    $tope = 0;
                    break;
                }
                $visitado[$minuto][$nuevo[0]][$nuevo[1]] = 1;
                $cola[$tope++] = [
                    'pos' => $nuevo,
                    'min' => $minuto
                ];
            }
        }
    }
    /// caso no hacer nada
    $nuevo = $actual['pos'];
    if(!isset($viento[$minuto][$nuevo[0]][$nuevo[1]]) && !isset($visitado[$minuto][$nuevo[0]][$nuevo[1]])){ /// podemos pasar
        $visitado[$minuto][$nuevo[0]][$nuevo[1]] = 1;
        $cola[$tope++] = [
            'pos' => $nuevo,
            'min' => $minuto
        ];
    }
    if($tope > 10000000){
        break;
    }
}
/// PARTE 1 check, ahora nos regresamos al inicio con la misma logica
$tope = 0;
$cola[$tope++] = array(
    'pos' => $fin,
    'min' => $respuesta
);
$inicioCola = 0;
$visitados = array();
$respuesta = -1;
//echo "n: $n, m: $m";
while($inicioCola < $tope){
    $actual = $cola[$inicioCola++];
    if(!isset($viento[$actual['min']+1])){
        /// se genera viento para el minuto min+1
        $minuto = $actual['min'] + 1;
        $viento[$minuto] = array();
        foreach($viento[$actual['min']] as $i=>$fila){
            foreach($fila as $j=>$vientos){
                foreach($vientos as $columna){
                    $act = [$i, $j];
                    $act[0] += $mov[$columna][0];
                    $act[1] += $mov[$columna][1];
                    if($mapa[$act[0]][$act[1]] == '#'){ /// rebota
                        if($columna == '>'){
                            $act[1] = 2;
                        }
                        if($columna == '<'){
                            $act[1] = $m-1;
                        }
                        if($columna == 'v'){
                            $act[0] = 2;
                        }
                        if($columna == '^'){
                            $act[0] = $n-1;
                        }
                    }
                    if(isset($viento[$minuto][$act[0]][$act[1]])){
                        $viento[$minuto][$act[0]][$act[1]][] = $columna;
                    }else{
                        $viento[$minuto][$act[0]][$act[1]] = [$columna];
                    }
                }
            }
        }
        //echo "Minuto: $minuto, ";
        // print_r($viento[$minuto]);
        // imprimir($mapa, $viento[$minuto], $n, $m);
    }
    /// ya que tenemos el siguiente viento, nos movemos nosotros
    $minuto = $actual['min'] + 1;
    foreach($mov as $mo){
        $nuevo = $actual['pos'];
        $nuevo[0] += $mo[0];
        $nuevo[1] += $mo[1];
        if(isset($mapa[$nuevo[0]][$nuevo[1]]) && $mapa[$nuevo[0]][$nuevo[1]] != '#'){
            
            if(!isset($viento[$minuto][$nuevo[0]][$nuevo[1]]) && !isset($visitado[$minuto][$nuevo[0]][$nuevo[1]])){ /// podemos pasar

                if($nuevo[0] == $inicio[0] && $nuevo[1] == $inicio[1]){
                    $respuesta = $minuto;
                    $tope = 0;
                    break;
                }
                $visitado[$minuto][$nuevo[0]][$nuevo[1]] = 1;
                $cola[$tope++] = [
                    'pos' => $nuevo,
                    'min' => $minuto
                ];
            }
        }
    }
    /// caso no hacer nada
    $nuevo = $actual['pos'];
    if(!isset($viento[$minuto][$nuevo[0]][$nuevo[1]]) && !isset($visitado[$minuto][$nuevo[0]][$nuevo[1]])){ /// podemos pasar
        $visitado[$minuto][$nuevo[0]][$nuevo[1]] = 1;
        $cola[$tope++] = [
            'pos' => $nuevo,
            'min' => $minuto
        ];
    }
    if($tope > 10000000){
        break;
    }
}

$tope = 0;
$cola[$tope++] = array(
    'pos' => $inicio,
    'min' => $respuesta
);
$inicioCola = 0;
$visitados = array();
$respuesta = -1;
//echo "n: $n, m: $m";
while($inicioCola < $tope){
    $actual = $cola[$inicioCola++];
    if(!isset($viento[$actual['min']+1])){
        /// se genera viento para el minuto min+1
        $minuto = $actual['min'] + 1;
        $viento[$minuto] = array();
        foreach($viento[$actual['min']] as $i=>$fila){
            foreach($fila as $j=>$vientos){
                foreach($vientos as $columna){
                    $act = [$i, $j];
                    $act[0] += $mov[$columna][0];
                    $act[1] += $mov[$columna][1];
                    if($mapa[$act[0]][$act[1]] == '#'){ /// rebota
                        if($columna == '>'){
                            $act[1] = 2;
                        }
                        if($columna == '<'){
                            $act[1] = $m-1;
                        }
                        if($columna == 'v'){
                            $act[0] = 2;
                        }
                        if($columna == '^'){
                            $act[0] = $n-1;
                        }
                    }
                    if(isset($viento[$minuto][$act[0]][$act[1]])){
                        $viento[$minuto][$act[0]][$act[1]][] = $columna;
                    }else{
                        $viento[$minuto][$act[0]][$act[1]] = [$columna];
                    }
                }
            }
        }
        //echo "<h4>Minuto: $minuto</h4>";
        // print_r($viento[$minuto]);
        // imprimir($mapa, $viento[$minuto], $n, $m);
    }
    /// ya que tenemos el siguiente viento, nos movemos nosotros
    $minuto = $actual['min'] + 1;
    foreach($mov as $mo){
        $nuevo = $actual['pos'];
        $nuevo[0] += $mo[0];
        $nuevo[1] += $mo[1];
        if(isset($mapa[$nuevo[0]][$nuevo[1]]) && $mapa[$nuevo[0]][$nuevo[1]] != '#'){
            
            if(!isset($viento[$minuto][$nuevo[0]][$nuevo[1]]) && !isset($visitado[$minuto][$nuevo[0]][$nuevo[1]])){ /// podemos pasar

                if($nuevo[0] == $fin[0] && $nuevo[1] == $fin[1]){
                    $respuesta = $minuto;
                    $tope = 0;
                    break;
                }
                $visitado[$minuto][$nuevo[0]][$nuevo[1]] = 1;
                $cola[$tope++] = [
                    'pos' => $nuevo,
                    'min' => $minuto
                ];
            }
        }
    }
    /// caso no hacer nada
    $nuevo = $actual['pos'];
    if(!isset($viento[$minuto][$nuevo[0]][$nuevo[1]]) && !isset($visitado[$minuto][$nuevo[0]][$nuevo[1]])){ /// podemos pasar
        $visitado[$minuto][$nuevo[0]][$nuevo[1]] = 1;
        $cola[$tope++] = [
            'pos' => $nuevo,
            'min' => $minuto
        ];
    }
    if($tope > 10000000){
        break;
    }
}

// //echo $tope.", ".$inicioCola;
echo "Parte 2: $respuesta";