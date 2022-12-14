<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-14.txt');

$lineas = explode('
', $input);
$total = 0;
$mapa = array();
for($i=0; $i<2000; $i++){
    $mapa[$i] = array();
    for($j=0; $j<2000; $j++){
        $mapa[$i][$j] = '.';
    }
}
// function imprimir($mapa){
//     echo "<hr>Mapa<br><table>";
//     for($i=0; $i<13; $i++){
//         echo "<tr>";
//         for($j=489; $j<515; $j++){
//             echo "<td style='text-align:center'>";
//             echo $mapa[$i][$j];
//             echo "</td>";
//         }
//         echo "</tr>";
//     }   
//     echo "</table>";
// }
$xMaximo = 0;
$yMaximo = 0;
foreach($lineas as $line){
    $puntos = explode(" -> ", $line);
    $actual = null;
    // echo "linea: $line<br>";
    foreach($puntos as $punti){
        $point = explode(",", $punti);
        $point = array_reverse($point);
        if($actual == null){
            $actual = $point;
            // echo "primer punto es inexistente";
        }else{
            $menor = $actual[1] < $point[1] ? $actual : $point;
            $mayor = $actual[1] > $point[1] ? $actual : $point;
            if($actual[1] == $point[1]){
                $menor = $actual[0] < $point[0] ? $actual : $point;
                $mayor = $actual[0] > $point[0] ? $actual : $point;
            }
            // echo "ok for";
            for($i = $menor[0]; $i<=$mayor[0]; $i++){
                for($j = $menor[1]; $j<=$mayor[1]; $j++){
                    $mapa[$i][$j] = '#';
                    $xMaximo = max($i, $xMaximo);
                    $yMaximo = max($j, $yMaximo);
                }
            }
            $actual = $point;
        }
    }
}

$detener = false;

$movimientos = [
    [1, 0],
    [1, -1],
    [1, 1]
];
// echo "Limites: X[".$xMaximo."] Y[".$yMaximo."]";
for($i=0; $i<2000; $i++){
    $mapa[$xMaximo+2][$i] = '#';
}
while(!$detener){
    $arena = [0, 500];

    $mapa[$arena[0]][$arena[1]] = '+';
    $bajando = true;
    while($bajando){
        $bajando = false;
        foreach($movimientos as $mov){
            $nuevo = $arena;
            $nuevo[0] += $mov[0];
            $nuevo[1] += $mov[1];
            // if($nuevo[0] > $xMaximo){
            //     echo "SE DETUVO";
            //     print_r($nuevo);
            //     $detener = true;
            //     $bajando = false;
            //     break;
            // }

            if($mapa[$nuevo[0]][$nuevo[1]] == '.'){ /// puedo seguir bajando
                $arena = $nuevo;
                $bajando = true;
                break;           
            }
        }
    }
    if($arena[0] == 0 && $arena[1] == 500)
        $detener = true;
    $mapa[$arena[0]][$arena[1]] = 'o';

    $total++;
}
// imprimir($mapa);

// echo "<pre>";
//                         print_r($cola[$indiceCola-1]);
//                         echo "</pre>";
// echo "<br>Lineas: ".count($lineas)."<br>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

echo "Parte 2: " . ($total);

