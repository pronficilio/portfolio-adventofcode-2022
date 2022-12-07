<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-7.txt');

$lineas = explode('
', $input);
// echo "Lineas: ".count($lineas)."<br>";

$_SESSION['arbol'] = array();
$tope = 0;
$profundidadActual[$tope] = 0;
$padre = "";

function meteCarpeta($carpeta){
    $_SESSION['arbol'][] = array(
        "dir" => $carpeta,
        "pesoTotal" => 0,
        "padre" => 0,
        "archivos" => array(),
        "carpetas" => array(),
        "ubicacion" => array()
    );
    return count($_SESSION['arbol']);
}
meteCarpeta('/');

$creando = false;
foreach($lineas as $i=>$fila){ 
    //echo "-$fila<br>";
    if($i == 0) continue;
    $comando = explode(" ", $fila);
    if($comando[0] == '$'){ /// es un comando
        $creando = false;
        if($comando[1] == 'cd'){ /// nos metemos a una carpeta que debería existir
            if($comando[2] == '..'){
                $tope--;
                continue;
            }else{
                $ubicacion = array_search($comando[2], $_SESSION['arbol'][$profundidadActual[$tope]]["carpetas"]);
                $profundidadActual[$tope+1] = $_SESSION['arbol'][$profundidadActual[$tope]]["ubicacion"][$ubicacion];
                $tope++;
            }
        }
        if($comando[1] == 'ls'){ /// se crean carpetas y archivos
            $creando = true;
        }
    }else{
        if($comando[0] == 'dir'){ /// se crea carpeta nueva OJO; NO VA A FUNCIONAR BIEN SI REPITEN COMANDOS
            $id = meteCarpeta($comando[1]); /// se guardo en posicion i
            $_SESSION['arbol'][$profundidadActual[$tope]]["carpetas"][] = $comando[1];
            $_SESSION['arbol'][$profundidadActual[$tope]]["ubicacion"][] = $id-1;
        }else{
            $_SESSION['arbol'][$profundidadActual[$tope]]["archivos"][] = $comando[0];
            for($k = 0; $k<=$tope; $k++){
                $_SESSION['arbol'][$profundidadActual[$k]]["pesoTotal"] += $comando[0];
            }
        }
    }
}

$respuesta = 0;
$memoriaTotal = 70000000;
$totalMemoriaUsada = $_SESSION['arbol'][0]["pesoTotal"];
$archivosAEliminar = array();
foreach($_SESSION['arbol'] as $i=>$nodo){
    if($nodo["pesoTotal"] <= 100000){
        $respuesta += $nodo["pesoTotal"];
    }
    $archivosAEliminar[] = $nodo["pesoTotal"];
}
sort($archivosAEliminar);
$parte2 = 0;
for($i=0; $i<count($archivosAEliminar); $i++){
    //echo $archivosAEliminar[$i].": ".($memoriaTotal - $totalMemoriaUsada - $archivosAEliminar[$i]);
    if($memoriaTotal - $totalMemoriaUsada + $archivosAEliminar[$i] > 30000000){
        //echo $archivosAEliminar[$i]."___<br>";
        $parte2 = $archivosAEliminar[$i];
        break;
    }
    // echo "<br>";
}

// echo "<pre>".json_encode($_SESSION['arbol'])."</pre>";
// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";
// echo "<br>ya";
echo "Parte 1: $respuesta\nParte 2: $parte2";
