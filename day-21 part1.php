<?php
session_start();
ini_set('max_execution_time', 500);

$input="root: pppw + sjmn
dbpl: 5
cczh: sllz + lgvd
zczc: 2
ptdq: humn - dvpt
dvpt: 3
lfqf: 4
humn: 5
ljgn: 2
sjmn: drzm * dbpl
sllz: 4
pppw: cczh / lfqf
lgvd: ljgn * ptdq
drzm: hmdt - zczc
hmdt: 32";
$input = file_get_contents('inputs/day-21.txt');
$lineas = explode("
", $input);

$monos = array();
foreach($lineas as $line){
    $mono = explode(": ", $line);
    $nombre = $mono[0];
    if(is_numeric($mono[1])){ // just yells
        $monos[$nombre] = array(
            "nombre" => $nombre,
            "val" => intval($mono[1])
        );
    }else{
        $require = explode(" ", $mono[1]);
        $monos[$nombre] = array(
            "nombre" => $nombre,
            "val" => null,
            "mono1" => $require[0],
            "mono2" => $require[2],
            "op" => $require[1]
        );
    }
}

function recursiva($monos, $monoActual){
    if($monoActual["val"] == null){ /// necesita resultados de otros monos
        $mono1 = recursiva($monos, $monos[$monoActual["mono1"]]);
        $mono2 = recursiva($monos, $monos[$monoActual["mono2"]]);
        if($monoActual['op'] == '+'){
            $monos[$monoActual['nombre']]["val"] = $mono1 + $mono2;
        }
        if($monoActual['op'] == '-'){
            $monos[$monoActual['nombre']]["val"] = $mono1 - $mono2;
        }
        if($monoActual['op'] == '*'){
            $monos[$monoActual['nombre']]["val"] = $mono1 * $mono2;
        }
        if($monoActual['op'] == '/'){
            $monos[$monoActual['nombre']]["val"] = $mono1 / $mono2;
        }
        return $monos[$monoActual['nombre']]["val"];
    }else{
        return $monoActual['val'];
    }
}
$respuesta = recursiva($monos, $monos["root"]);
echo "Parte 1: $respuesta";

