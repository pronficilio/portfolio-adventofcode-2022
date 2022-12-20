<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-21.txt');

$inpsut="root: pppw + sjmn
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
$lineas = explode("
", $input);

$_SESSION['monos'] = array();
foreach($lineas as $line){
    $mono = explode(": ", $line);
    $nombre = $mono[0];
    if(is_numeric($mono[1])){ // just yells
        $_SESSION['monos'][$nombre] = array(
            "nombre" => $nombre,
            "val" => intval($mono[1])
        );
    }else{
        $require = explode(" ", $mono[1]);
        $_SESSION['monos'][$nombre] = array(
            "nombre" => $nombre,
            "val" => null,
            "mono1" => $require[0],
            "mono2" => $require[2],
            "op" => $require[1]
        );
    }
}
function hasHuman($monoActual){
    if($monoActual["nombre"] == 'humn')
        return true;
    if(isset($monoActual["mono1"])){
        $_SESSION['monos'][$monoActual['nombre']]['val'] = null; // borra resultados anteriores
        $mono1 = hasHuman($_SESSION['monos'][$monoActual["mono1"]]);
        $mono2 = hasHuman($_SESSION['monos'][$monoActual["mono2"]]);
        return $mono1 | $mono2;
    }else{
        return false;
    }
}

function recursiva($monoActual){
    if($monoActual["val"] == null){ /// necesita resultados de otros monos
        $mono1 = recursiva($_SESSION['monos'][$monoActual["mono1"]]);
        $mono2 = recursiva($_SESSION['monos'][$monoActual["mono2"]]);
        if($monoActual['op'] == '+'){
            $_SESSION['monos'][$monoActual['nombre']]["val"] = $mono1 + $mono2;
        }
        if($monoActual['op'] == '-'){
            $_SESSION['monos'][$monoActual['nombre']]["val"] = $mono1 - $mono2;
        }
        if($monoActual['op'] == '*'){
            $_SESSION['monos'][$monoActual['nombre']]["val"] = $mono1 * $mono2;
        }
        if($monoActual['op'] == '/'){
            $_SESSION['monos'][$monoActual['nombre']]["val"] = $mono1 / $mono2;
        }
        return $_SESSION['monos'][$monoActual['nombre']]["val"];
    }else{
        return $monoActual['val'];
    }
}
$humano1 = hasHuman($_SESSION['monos'][$_SESSION['monos']["root"]["mono1"]]);
$humano2 = hasHuman($_SESSION['monos'][$_SESSION['monos']["root"]["mono2"]]);

$respuesta = 0;
if($humano1){
    // echo "lo tiene el mono1\n";
    $mono2 = recursiva($_SESSION['monos'][$_SESSION['monos']["root"]["mono2"]]);
    $izq = 1; 
    $der = 1000000000000000;
    while($izq+1 < $der){
        $res = intval(($izq + $der)/2);
        $_SESSION['monos']["humn"]['val'] = $res;
        $mono1 = recursiva($_SESSION['monos'][$_SESSION['monos']["root"]["mono1"]]);
        if($mono1 == $mono2){
            $respuesta = $res;
            break;
        }
        if($mono1 > $mono2){
            $izq = $res;
        }else{
            $der = $res;
        }
        // echo "izq: $izq, der: $der\n";
        hasHuman($_SESSION['monos'][$_SESSION['monos']["root"]["mono1"]]);
    }
    // for($res = 1; $res <= 100; $res++){
    //     $_SESSION['monos']["humn"]['val'] = $res;
    //     $mono1 = recursiva($_SESSION['monos'][$_SESSION['monos']["root"]["mono1"]]);
    //     echo "$mono1, ";
    //     if($mono1 == $mono2){
    //         $respuesta = $res;
    //         break;
    //     }
    //     hasHuman($_SESSION['monos'][$_SESSION['monos']["root"]["mono1"]]);
    // }
}else{
    echo "\nlo tiene mono2\n";
    $mono1 = recursiva($_SESSION['monos'][$_SESSION['monos']["root"]["mono1"]]);
    echo "mono1\n";
    print_r($mono1);
    echo "\n\n";
}
echo "\nParte 2: $respuesta";

