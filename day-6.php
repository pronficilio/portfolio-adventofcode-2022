<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-6.txt');
//$lineas = explode('', $input);



// echo "Lineas: ".count($lineas)."<br>";

// foreach($lineas as $fila){ 
// }

$len = strlen($input);
$letras = 0;
// echo "len: $len.<br>";
$cubeta = array();
$orden = array();
$ini = 0;
$fin = 0;
$max = 0;
$parte1 = 0;
$parte2 = 0;
for($i=0; $i<$len && $max < 5000; $i++){
    $max++;
    if($letras == 0){
        $cubeta = array();
        $orden = array();
    }
    while(!empty($cubeta[$input[$i]])){
        unset($cubeta[$orden[$ini]]); /// la eliminamos
        $ini++;
        $letras--;
    }
    if(empty($cubeta[$input[$i]])){
        $cubeta[$input[$i]] = 1;
        $orden[] = $input[$i];
        $fin++;
        $letras++;
        if($letras == 4 && $parte1 == 0){
            $parte1 = $i + 1;
        }
        if($letras == 14){
            $parte2 = $i + 1;
            break;
        }
    }
}

echo "Parte 1: $parte1\nParte 2: $parte2";

