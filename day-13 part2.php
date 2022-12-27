<?php
session_start();
ini_set('max_execution_time', 500);

$input="[1,1,3,1,1]
[1,1,5,1,1]

[[1],[2,3,4]]
[[1],4]

[9]
[[8,7,6]]

[[4,4],4,4]
[[4,4],4,4,4]

[7,7,7,7]
[7,7,7]

[]
[3]

[[[]]]
[[]]

[1,[2,[3,[4,[5,6,7]]]],8,9]
[1,[2,[3,[4,[5,6,0]]]],8,9]";

$input = file_get_contents('inputs/day-13.txt');

$total = 0;

$lineas = explode('

', $input);

function estanOrdenados($arr, $arr2){
    $i_uno = 0;
    $i_dos = 0;
    while($i_uno < count($arr) && $i_dos < count($arr2)){
        // echo " - Compare " . json_encode($arr[$i_uno]) . " vs " . json_encode($arr2[$i_dos])."<br>";
        if(is_array($arr[$i_uno])){
            // echo "-(arr1)";
            if(is_array($arr2[$i_dos])){
                $res = estanOrdenados($arr[$i_uno], $arr2[$i_dos]);
            }else{
                $res = estanOrdenados($arr[$i_uno], array($arr2[$i_dos]));
            }
            if($res == 0){
                $i_uno++;
                $i_dos++;    
            }else{
                return $res;
            }
            continue;
        }
        if(is_array($arr2[$i_dos])){
            // echo "-(arr2)";
            $res = estanOrdenados(array($arr[$i_uno]), $arr2[$i_dos]);
            if($res == 0){
                $i_uno++;
                $i_dos++;    
            }else{
                return $res;
            }
            continue;
        }
        if($arr[$i_uno] < $arr2[$i_dos]){
            // echo "ORDENADO<br>";
            return 1;
        }
        if($arr[$i_uno] > $arr2[$i_dos]){
            // echo "Orden inaceptable, falso<br>";
            return -1;
        }
        if($arr[$i_uno] == $arr2[$i_dos]){
            $i_uno++;
            $i_dos++;
            continue;
        }
        
    }
    if(count($arr2) == $i_dos && count($arr) == $i_uno){
        // echo "... no se puede saber...";
        return 0;
    }
    if(count($arr2) == $i_dos){
        // echo "Derecha sin items, falso<br>";
        return -1;
    }
    // echo "Izquierda sin items, bien ordenados<br>";
    return 1;
}

$total = 0;
$arreglos = array([[2]], [[6]]);
foreach($lineas as $i_par=>$par){
    // echo "<br><br>== Pair ".($i_par+1)." ==<br>";
    $pairs = explode('
', $par);
    $uno = json_decode($pairs[0]);
    $dos = json_decode($pairs[1]);
    //echo ".-. Compare ".$pairs[0]." vs ".$pairs[1]."<br>";
    // var_dump($uno);
    // echo "<pre>";
    // print_r($uno);
    // echo "</pre>";
    
    // echo "<pre>";
    // print_r($dos);
    // echo "</pre>";
    
    //$get = estanOrdenados($uno, $dos);
    // if($get === 1){
    //     $total += $i_par+1;
    // }
    $arreglos[] = $uno;
    $arreglos[] = $dos;
}

for($i=0; $i<count($arreglos); $i++){
    for($j=0; $j<count($arreglos)-1; $j++){
        $get = estanOrdenados($arreglos[$j], $arreglos[$j+1]);
        if($get === 1){ /// cambalache
            $aux = $arreglos[$j];
            $arreglos[$j] = $arreglos[$j+1];
            $arreglos[$j+1] = $aux;
        }
    }
}
$arreglos = array_reverse($arreglos);
$total = 1;
foreach($arreglos as $i=>$arr){
    // echo ($i+1).": ".
    if(json_encode($arr) == '[[2]]' || json_encode($arr) == '[[6]]'){
        $total *= ($i+1);
    }
    // echo "<br>";
}
// echo "<pre>";
//                         print_r($cola[$indiceCola-1]);
//                         echo "</pre>";
// echo "<br>Lineas: ".count($lineas)."<br>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

// echo "<br>ya";
echo "Parte 2: " . $total;
