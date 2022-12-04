<?php
session_start();
ini_set('max_execution_time', 300);

$input = file_get_contents('inputs/day-4.txt');

//$input = "";


$lineas = explode('
', $input);
// echo "Lineas: ".count($lineas)."<br>";
$solapes = 0;
$contiene = 0;
foreach($lineas as $linea){
    $pareja = explode(",", $linea);
    $r1 = explode("-", $pareja[0]);
    $r2 = explode("-", $pareja[1]);

    if(($r1[0] <= $r2[0] && $r1[1] >= $r2[1]) ||
       ($r2[0] <= $r1[0] && $r2[1] >= $r1[1])){
        $contiene++;
        //echo "contiene: ".$linea."<br>";
    }

    if($r1[0] <= $r2[0] && $r1[1] >= $r2[0]){ /// contenido r1 en r2
        $solapes++;
        //echo "solape: ".$linea."<br>";
    }else{
        if($r1[0] >= $r2[0] && $r1[0] <= $r2[1]){ /// contenido en 
            $solapes++;
            //echo "solape: ".$linea."<br>";
        }
    }
}
// echo "primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

echo "Parte 1: ".$contiene."\n";
echo "Parte 2: ".$solapes."\n";
   