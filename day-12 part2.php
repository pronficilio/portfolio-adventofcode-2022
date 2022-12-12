<?php
session_start();
ini_set('max_execution_time', 500);
$input = file_get_contents('inputs/day-12.txt');
// $input = "Sabqponm
// abcryxxl
// accszExk
// acctuvwj
// abdefghi";

$total = 0;

$lineas = explode('
', $input);

$inicio = [0, 0];
$fin = [0, 0];
$_SESSION['mapa'] = array();
$visitados = array();
$cola = array();
foreach($lineas as $x=>$line){
    $_SESSION['mapa'][$x] = array();
    $visitados[] = array();
    for($i=0; $i<strlen($line); $i++){
        $_SESSION['mapa'][$x][] = $line[$i] == 'S' ? 'a' : $line[$i];
        if($line[$i] == 'S' || $line[$i] == 'a'){
            // $inicio[0] = $x;
            // $inicio[1] = $i;
            $cola[] = array(
                "pos" => [$x, $i],
                "altura" => 'a',
                "pasos" => 0,
                "padre" => -1,
                "mov" => 0
            );
        }
        if($line[$i] == 'E'){
            $fin[0] = $x;
            $fin[1] = $i;
        }
    }
}
$movimientos = [
    [1, 0],
    [0, -1],
    [0, 1],
    [-1, 0]
    
];

// $cola[] = array(
//     "pos" => $inicio,
//     "altura" => 'a',
//     "pasos" => 0,
//     "padre" => -1,
//     "mov" => 0
// );
// echo "INICIO:<pre>";
//     print_r($cola);
//     echo "</pre>";
$mapeoLetras = [
    'a'=>1,
    'b'=>2,
    'c'=>3,
    'd'=>4,
    'e'=>5,
    'f'=>6,
    'g'=>7,
    'h'=>8,
    'i'=>9,
    'j'=>10,
    'k'=>11,
    'l'=>12,
    'm'=>13,
    'n'=>14,
    'o'=>15,
    'p'=>16,
    'q'=>17,
    'r'=>18,
    's'=>19,
    't'=>20,
    'u'=>21,
    'v'=>22,
    'w'=>23,
    'x'=>24,
    'y'=>25,
    'z'=>26,
    'E'=>26
];
$indiceCola = 0;
$visitados[$inicio[0]][$inicio[1]] = 1;
$movi = ['A', 'B', 'I', 'D'];
$mapaCamino = array();

while($indiceCola < count($cola)){
    $actual = $cola[$indiceCola++];
    // echo "<pre>";
    // print_r($actual);
    // echo "</pre>";
    $actual['padre'] = $indiceCola-1;
    // $visitados[$actual["pos"][0]][$actual["pos"][1]] = $actual["pasos"];
    foreach($movimientos as $mov=>$delta){
        // echo "mov $mov<br>";
        $nuevo = $actual;
        $nuevo["pos"][0] += $delta[0];
        $nuevo["pos"][1] += $delta[1];
        $nuevo["mov"] = $mov;
        $nuevo["pasos"]++;
        
        if($nuevo["pos"][0] >= 0 && $nuevo["pos"][0] < count($_SESSION['mapa']) &&
           $nuevo["pos"][1] >= 0 && $nuevo["pos"][1] < count($_SESSION['mapa'][0])){
            // echo 1;
            if(!isset($visitados[$nuevo["pos"][0]][$nuevo["pos"][1]]) || $visitados[$nuevo["pos"][0]][$nuevo["pos"][1]] > $nuevo["pasos"]){
                // echo 2;
                
                // echo "<pre>";
                // print_r($nuevo);
                // echo "</pre>";
                $letraInicio = intval($mapeoLetras[$nuevo["altura"]]);
                $letraDestino = intval($mapeoLetras[$_SESSION['mapa'][$nuevo["pos"][0]][$nuevo["pos"][1]]]);
                $diff = abs($letraInicio - $letraDestino);
                // echo "diff: $diff<br>";
                if($letraDestino == $letraInicio || $letraDestino-1 == $letraInicio || $letraDestino < $letraInicio){

                    $visitados[$nuevo["pos"][0]][$nuevo["pos"][1]] = $nuevo["pasos"];
                    $nuevo["altura"] = $_SESSION['mapa'][$nuevo["pos"][0]][$nuevo["pos"][1]];

                    
                    $cola[] = $nuevo;


                    if($_SESSION['mapa'][$nuevo["pos"][0]][$nuevo["pos"][1]] == 'E'){
                        $mapaCamino = array();
                        // echo "SALIDA!!<br>";
                        // echo "<pre>";
                        // print_r($nuevo);
                        // echo "</pre>";
                        // echo ($nuevo["pasos"]);
                        //exit();

                        $tmp = $nuevo;
                        while($tmp["padre"] != -1){
                             $tmp = $cola[$tmp["padre"]];
                             $mapaCamino[$tmp["pos"][0]][$tmp["pos"][1]] = $tmp["mov"];
                             //echo "padre: ".$tmp["padre"]."<br>";
                        }
                    }
                }
                
            }
        }
    }
}
// echo "<hr>".$indiceCola;
// echo "<hr>";
// foreach($_SESSION['mapa'] as $f=>$fila){
//     foreach($fila as $c=>$col){
//        echo $col;
        
//     }
//     echo "<br>";
// }
$conteo = 0;
// echo "<table>";
foreach($_SESSION['mapa'] as $f=>$fila){
    // echo "<tr>";
    foreach($fila as $c=>$col){
        
        if(isset($mapaCamino[$f][$c])){
            // echo "<td style='text-align:center; background:yellow'>";
            // echo $movi[$mapaCamino[$f][$c]];
            $conteo++;
            // echo $col;
        }else{
            // echo "<td style='text-align:center; '>";
            // echo $col;
        }
        // echo "</td>";
    }
    // echo "</tr>";
}
// echo "</table>";
// echo "<pre>";
//                         print_r($cola[$indiceCola-1]);
//                         echo "</pre>";
// echo "<br>Lineas: ".count($lineas)."<br>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

// echo "<br>ya";
echo "Parte 2: " . $conteo;
