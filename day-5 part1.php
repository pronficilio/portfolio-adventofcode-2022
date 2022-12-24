<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-5.txt');
$input = explode('

', $input);
$mapa = $input[0];
$input = $input[1];

/*
$mapa = "    [D]    
[N] [C]    
[Z] [M] [P]
 1   2   3 ";
$input = "move 1 from 2 to 1
move 3 from 1 to 3
move 2 from 2 to 1
move 1 from 1 to 2";*/

$lineas = explode('
', $input);
$mapa = explode('
', $mapa);
//echo "Lineas: ".count($lineas)."<br>";

$pilas = array();
$contador = array();
foreach($mapa as $fila){
    for($i=0; $i<strlen($fila); $i++){
        if($fila[$i] == '['){
            $stack = intval($i / 4);
            $letra = $fila[++$i];
            /// corchete que cierra
            $i++;
            if($stack == 3){
                //echo "Si hay... se supone que si guarde";
            }
            $pilas[intval($stack)][] = $letra;
            if(empty($contador[intval($stack)])){
                $contador[intval($stack)] = 0;
            }
            $contador[intval($stack)] = $contador[intval($stack)] + 1;
        }
    }
}
foreach($pilas as $i=>$p){
    $pilas[$i] = array_reverse($p);
}
// for($i=0; $i<count($pilas); $i++){
//     echo "$i: ";
//     echo json_encode($pilas[$i])."..<br>";
// }

foreach($lineas as $fila){ 
    //move 1 from 2 to 1
    // 0   1  2   3  4 5
    $entrada = explode(" ", $fila);
    //echo json_encode($entrada)."...<br>";
    $origen = intval($entrada[3]) - 1;
    $cantidad = intval($entrada[1]);
    $destino = intval($entrada[5]) - 1;

    $arrSeVa = [];
    for($i=0; $i<$cantidad; $i++){
        $seVa = $pilas[$origen][ --$contador[$origen] ];
        unset($pilas[$origen][ $contador[$origen] ]);
        $arrSeVa[] = $seVa;
        ///$pilas[$destino][ $contador[$destino]++ ] = $seVa;
    }
    //$arrSeVa = array_reverse($arrSeVa);
    foreach($arrSeVa as $seVa){
        $pilas[$destino][ $contador[$destino]++ ] = $seVa;
    }
    //echo "<pre>".$pilas."</pre>";
}

echo "Parte 1: ";
for($i=0; $i<count($pilas); $i++){
    if($contador[$i] > 0)
        echo $pilas[$i][$contador[$i]-1];
}

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

// for($i=0; $i<count($pilas); $i++){
//     echo "$i: ";
//     echo json_encode($pilas[$i])."..<br>";
// }

// echo "<br>ya";
// echo "<br>Respuesta: ";
   