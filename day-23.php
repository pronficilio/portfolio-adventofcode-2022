<?php
session_start();
ini_set('max_execution_time', 500);
echo "Inicio\n";

$input = file_get_contents('inputs/day-23.txt');

$lineas = explode("
", trim($input));

$mapa = [];

foreach($lineas as $i=>$line){
    for($j=0; $j<strlen($line); $j++){
        if ($line[$j] == '#'){
            $mapa[json_encode([$i, $j])] = 0;
        }
    }
}
// print_r($mapa);
$movimientos = [
    'N' => [[-1, -1], [-1, 0], [-1, 1]],
    'S' => [[1, -1], [1, 0], [1, 1]],
    'W' => [[-1, -1], [0, -1], [1, -1]],
    'E' => [[-1, 1], [0, 1], [1, 1]]
];

$parte1 = 0;
$parte2 = 0;

$ronda = 0;
$parte1 = $parte2 = $ronda = 0;
$antiCiclo = 5000;
while (true){ /// while($antiCiclo > 0){
    $antiCiclo--;
    $parte2 = ++$ronda;
    $seMueve = true;
    $propuestas = [];
    foreach ($mapa as $coor => $x){
        [$fila, $col] = json_decode($coor);
        $puede_moverse = false;
        foreach ([-1, 0, 1] as $nuevaFila)
            foreach ([-1, 0, 1] as $nuevaColumna)
                if ($nuevaFila || $nuevaColumna)
                    $puede_moverse |= array_key_exists(json_encode([$fila+$nuevaFila, $col+$nuevaColumna]), $mapa);

        if (!$puede_moverse){
            // print_r($coor);
            continue;
        }

        foreach ($movimientos as $movi) {
            if (!array_key_exists(json_encode([$fila+$movi[0][0], $col+$movi[0][1]]), $mapa)){
                if (!array_key_exists($mk = json_encode([$fila+$movi[1][0], $col+$movi[1][1]]), $mapa)){
                    if (!array_key_exists(json_encode([$fila+$movi[2][0], $col+$movi[2][1]]), $mapa)){
                        $propuestas[$mk][] = $coor;
                        break;
                    }
                }
            }
        }
    }

    foreach ($propuestas as $mk => $mv) {
        if (count($mv) == 1){
            $seMueve = false;
            unset($mapa[$mv[0]]);
            $mapa[$mk] = 0;
        }
    }

    array_push($movimientos, array_shift($movimientos));

    if ($ronda == 10){
        [$fila1, $fila2, $col1, $col2, $e_count] = array_reduce(array_keys($mapa),
            function($carry, $item) {
                [$fila, $col] = json_decode($item);
                return [
                    min($carry[0],$fila), 
                    max($carry[1],$fila),
                    min($carry[2],$col),
                    max($carry[3],$col),
                    $carry[4]+1
                ];
            },
            [666666666, -666666666, 666666666, -666666666, 0]);
        $parte1 = (($fila2-$fila1+1) * ($col2-$col1+1)) - $e_count;
    }

    if ($seMueve){
        break;
    }
}

echo "Fin\n";

echo "Parte 1: $parte1\n";
echo "Parte 2: $parte2\n";
