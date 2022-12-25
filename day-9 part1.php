<?php
session_start();
ini_set('max_execution_time', 500);
$input = file_get_contents('inputs/day-9.txt');
// $input = "R 4
// U 4
// L 3
// D 1
// R 4
// D 1
// L 5
// R 2";

// $input="R 5
// U 8
// L 8
// D 3
// R 17
// D 10
// L 25
// U 20";
$lineas = explode('
', $input);


$mapa = array();
//$cola = array(100, 100);
$colas = array();
for($i=0; $i<=2; $i++){
    $colas[$i] = array(100, 100);
}
$cabeza = array(100, 100);
$visitado = array();

$movimientos = [
    'U' => array(0, -1),
    'D' => array(0, 1),
    'R' => array(-1, 0),
    'L' => array(1, 0)
];

//echo json_encode($cola);

function imprime($visitado){
    for($i=96; $i<=100; $i++){
        for($j=100; $j>=95; $j--){
            if(!isset($visitado[$j][$i]))
                echo 'x';
            else
                echo $visitado[$j][$i];
        }
        echo "<br>";
    }
    echo "---<br>";
}
$visitado[$cabeza[0]][$cabeza[1]] = true;
foreach($lineas as $kk=>$line){
    $instruccion = explode(" ", $line);

    // echo "<hr>$line....<br>";
    for($i=0; $i<$instruccion[1]; $i++){
        $colas[0][0] = $colas[0][0] + $movimientos[$instruccion[0]][0];    
        $colas[0][1] = $colas[0][1] + $movimientos[$instruccion[0]][1];
        //$visitado[$colas[0][0]][$colas[0][1]] = 0;
        for($j=1; $j<=2; $j++){
            // $colas[$j][0] = $colas[$j][0] + $movimientos[$instruccion[0]][0];    
            // $colas[$j][1] = $colas[$j][1] + $movimientos[$instruccion[0]][1];

            $seMueveCola = false;
            $distanciaX = abs($colas[$j-1][0] - $colas[$j][0]);
            
            $distanciaY = abs($colas[$j-1][1] - $colas[$j][1]);

            if(abs($colas[$j-1][0] - $colas[$j][0]) > 1 || abs($colas[$j-1][1] - $colas[$j][1]) > 1){

                if($distanciaX == 0){ /// se movio en Y porque X esta intacto
                    $colas[$j][1] = ($colas[$j][1] > $colas[$j-1][1] ? $colas[$j-1][1] + 1 : $colas[$j-1][1] - 1);
                }
                if($distanciaY == 0){ /// se movio en X porque Y esta intacto
                    $colas[$j][0] = ($colas[$j][0] > $colas[$j-1][0] ? $colas[$j-1][0] + 1 : $colas[$j-1][0] - 1);
                }
                if($distanciaX && $distanciaY){
                    /// diagonal... hay 4 casos de diagonales
                    if($distanciaX == 2 && $distanciaY == 2){
                        // echo $distanciaX." ".$distanciaY;
                        // echo "diagonal doble? <br>".json_encode($colas[$j])."<br>".json_encode($colas[$j-1]);
                        $colas[$j][0] = ($colas[$j-1][0] - $colas[$j][0]) / 2 + $colas[$j][0];
                        $colas[$j][1] = ($colas[$j-1][1] - $colas[$j][1]) / 2 + $colas[$j][1];
                        // echo "diagonal doble? <br>".json_encode($colas[$j])."<br>".json_encode($colas[$j-1]);
                        
                    }else{
                        if($distanciaX == 2){
                            $colas[$j][1] = $colas[$j-1][1];
                            $colas[$j][0] = ($colas[$j-1][0] - $colas[$j][0]) / 2 + $colas[$j][0];
                        }else{
                            $colas[$j][0] = $colas[$j-1][0];
                            $colas[$j][1] = ($colas[$j-1][1] - $colas[$j][1]) / 2 + $colas[$j][1];
                        }
                    }
                }
            }
            //$visitado[$colas[$j][0]][$colas[$j][1]] = $j;
            //imprime($visitado);
        }
        
            $visitado[$colas[1][0]][$colas[1][1]] = 1;
        
        //echo "cabeza en: ".json_encode($cabeza)."<br>";
        //echo "cola en: ".json_encode($cola)."<br>";
        // if(count($colas) > 9){
        //     $contador = count($colas) - 1;
        //     $visitado[$colas[$contador-9][0]][$colas[$contador-9][1]] = true;
        // }
        //  $visitado[$colas[0][0]][$colas[0][1]] = 0;
        //  imprime($visitado);
         //unset($visitado);
    }
    
}

$total = 0;
foreach($visitado as $i=> $fil){
    //echo "fila $i " . count($fil);
    //echo "<br>";
    $total += count($fil);
}



// echo "<br>Lineas: ".count($lineas)."<br>";
// echo "<pre>".json_encode($lineas)."</pre>";
// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";
// echo "<br>ya";
echo "Parte 1: " . $total;
