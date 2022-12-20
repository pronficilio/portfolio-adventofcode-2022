<?php
session_start();
ini_set('max_execution_time', 500);

$input = file_get_contents('inputs/day-20.txt');

$lineas = explode('
', $input);

$listaEnlazada = array();

$n = count($lineas);
foreach($lineas as $i=>$num){
    $num *= 811589153;
    $listaEnlazada[$i] = [
        "val" => $num,
        "ant" => $i-1 == -1 ? $n-1 : $i-1,
        "sig" => $i+1 == $n ? 0 : $i+1
    ];
    $orden[$i] = [$i, $num];
}
echo "Inicio\n";
for($k=0; $k<10; $k++){
    foreach($orden as $i=>$num){
        $aux = $orden[$i]; // en esta posicion esta el num original
        $auxMix = $listaEnlazada[$aux[0]];
        /// se recorre desde donde esta la pos original, $nuevaPos veces
        $nuevaPos = abs($num[1]);
        if($num[1] < 0){ /// para la derecha
            $nuevaPos %= ($n-1); // movemos $nuevaPos atras
            if($nuevaPos == 0)
                continue;
            $navegador = $orden[$i][0];
            for($j=0; $j<=$nuevaPos; $j++){
                $navegador = $listaEnlazada[$navegador]["ant"];
            }
            
        }else{
            $nuevaPos %= ($n-1); // movemos $nuevaPos adelante
            if($nuevaPos == 0)
                continue;
            $navegador = $orden[$i][0];
            for($j=0; $j<$nuevaPos; $j++){
                $navegador = $listaEnlazada[$navegador]["sig"];
            }    
            
        }
        $origen = $listaEnlazada[$aux[0]];
        $destino = $listaEnlazada[$navegador];

        // se elimina origen
        $listaEnlazada[ $origen["ant"] ]["sig"] = $origen["sig"];
        $listaEnlazada[ $origen["sig"] ]["ant"] = $origen["ant"];
        
        // se coloca en nueva posicion
        $listaEnlazada[ $aux[0] ]["sig"] = $destino["sig"];
        $listaEnlazada[ $aux[0] ]["ant"] = $navegador;

        // se conecta con la lista enlazada
        $listaEnlazada[ $destino["sig"] ]["ant"] = $aux[0];
        $listaEnlazada[ $navegador ]["sig"] = $aux[0];
    }
    echo "$k\n";
}
$ubicaCero = -1;
foreach($listaEnlazada as $i=>$v){
    if($v['val'] == 0){
        $ubicaCero = $i;
        // echo "ubicado...\n";
    }
}
$suma = 0;
$navegador = $ubicaCero;
for($j=0; $j<1000%$n; $j++){
    $navegador = $listaEnlazada[$navegador]["sig"];
}
// echo $listaEnlazada[$navegador]['val']."\n";
$suma += $listaEnlazada[$navegador]['val'];

$navegador = $ubicaCero;
for($j=0; $j<2000%$n; $j++){
    $navegador = $listaEnlazada[$navegador]["sig"];
}
// echo $listaEnlazada[$navegador]['val']."\n";
$suma += $listaEnlazada[$navegador]['val'];

$navegador = $ubicaCero;
for($j=0; $j<3000%$n; $j++){
    $navegador = $listaEnlazada[$navegador]["sig"];
}
// echo $listaEnlazada[$navegador]['val']."\n";
$suma += $listaEnlazada[$navegador]['val'];

echo "\nParte 2: $suma";

