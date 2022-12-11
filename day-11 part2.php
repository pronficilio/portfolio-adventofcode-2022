<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-11.txt');

$total = 0;

$monkeys = explode("
Monkey", $input);
$arr_monkey = array();

foreach($monkeys as $i=>$monkey){
    $lineas = explode('
', $monkey);
    $items = explode(": ", $lineas[1]);
    $items = explode(", ", $items[1]);
    $modulo = explode(" ", $lineas[3])[3];
    $operation = explode(" = ", $lineas[2]);
    $operation = explode(" ", $operation[1]);
    $dirTrue = explode("monkey ", $lineas[4])[1];
    $dirFalse = explode("monkey ", $lineas[5])[1];

    $arr_monkey[] = array(
        "items" => $items,
        "modulo" => $modulo,
        "operation" => $operation,
        "dirTrue" => intval($dirTrue),
        "dirFalse" => intval($dirFalse),
        "contador" => 0
    );
}
// echo "<pre>".json_encode($arr_monkey)."</pre>";
for($i=0; $i<10000; $i++){
    // inicia ronda con primer chango
    $futurosChangos = $arr_monkey;
    foreach($arr_monkey as $indice_chango=>$chango){
        $realItems = $arr_monkey[$indice_chango]['items'];
        foreach($realItems as $j=>$item){
            $worry = $item;
            $num = $chango["operation"][2];
            if($num == "old"){
                $num = $worry;
            }
            if($chango["operation"][1] == '+'){
                $worry += $num;
            }
            if($chango["operation"][1] == '*'){
                $worry *= $num;
            }
            //$worry = intval($worry / 3);
            $worry = $worry % 9699690;
            if($worry % $chango["modulo"] == 0){
                $arr_monkey[ $chango["dirTrue"] ]["items"][] = $worry;
            }else{
                /// avienta pa otro
                $arr_monkey[ $chango["dirFalse"] ]["items"][] = $worry;
            }
            $arr_monkey[$indice_chango]['contador']++;
        }
        /// yo pierdo objetos
        $arr_monkey[$indice_chango]['items'] = array();
    }
    //  echo "<hr>Ronda ".($i+1).": <br>";
    //  foreach($arr_monkey as $j=>$chango){
    //      echo "Chango $j: ".implode(", ", $chango['items'])."<br>";
    //  }
}

// echo "<hr><hr>";
$arrRespuesta = array();
foreach($arr_monkey as $j=>$chango){
    $arrRespuesta[] = $chango['contador'];
    // echo "Chango $j: ".$chango['contador']."<br>";
}
rsort($arrRespuesta);
$total= $arrRespuesta[0] * $arrRespuesta[1];

// echo "<br>Lineas: ".count($lineas)."<br>";
// var_dump($arr_monkey);
// echo "<pre>".json_encode($arr_monkey)."</pre>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

// echo "<br>ya";
echo "Parte 2: " . $total;
