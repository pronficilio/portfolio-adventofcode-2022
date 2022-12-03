<?php
session_start();
ini_set('max_execution_time', 5000);

$input = "Valve AA has flow rate=0; tunnels lead to valves DD, II, BB
Valve BB has flow rate=13; tunnels lead to valves CC, AA
Valve CC has flow rate=2; tunnels lead to valves DD, BB
Valve DD has flow rate=20; tunnels lead to valves CC, AA, EE
Valve EE has flow rate=3; tunnels lead to valves FF, DD
Valve FF has flow rate=0; tunnels lead to valves EE, GG
Valve GG has flow rate=0; tunnels lead to valves FF, HH
Valve HH has flow rate=22; tunnel leads to valve GG
Valve II has flow rate=0; tunnels lead to valves AA, JJ
Valve JJ has flow rate=21; tunnel leads to valve II";

$input="Valve QE has flow rate=3; tunnels lead to valves OU, ME, UX, AX, TW
Valve TN has flow rate=16; tunnels lead to valves UW, CG, WB
Valve UX has flow rate=0; tunnels lead to valves AA, QE
Valve HK has flow rate=5; tunnels lead to valves HT, QU, TW, WV, OK
Valve SK has flow rate=14; tunnels lead to valves GH, GA, XM
Valve HY has flow rate=0; tunnels lead to valves LG, AA
Valve BK has flow rate=0; tunnels lead to valves SZ, AA
Valve BY has flow rate=11; tunnels lead to valves SP, HS, DN, KD, TK
Valve GR has flow rate=0; tunnels lead to valves FE, OK
Valve OH has flow rate=0; tunnels lead to valves BM, KE
Valve DC has flow rate=0; tunnels lead to valves AX, XH
Valve YS has flow rate=0; tunnels lead to valves XH, EU
Valve KP has flow rate=0; tunnels lead to valves KI, OF
Valve LG has flow rate=0; tunnels lead to valves FE, HY
Valve FE has flow rate=4; tunnels lead to valves RU, GR, YI, LG, ME
Valve NK has flow rate=0; tunnels lead to valves SD, BM
Valve EU has flow rate=0; tunnels lead to valves NS, YS
Valve OF has flow rate=0; tunnels lead to valves CJ, KP
Valve TW has flow rate=0; tunnels lead to valves HK, QE
Valve GL has flow rate=0; tunnels lead to valves AF, CQ
Valve OU has flow rate=0; tunnels lead to valves KN, QE
Valve BM has flow rate=24; tunnels lead to valves GH, NK, YH, OH
Valve GA has flow rate=0; tunnels lead to valves SK, SZ
Valve EI has flow rate=17; tunnels lead to valves ZX, AF
Valve QN has flow rate=25; tunnel leads to valve SD
Valve ZX has flow rate=0; tunnels lead to valves EI, WB
Valve ME has flow rate=0; tunnels lead to valves QE, FE
Valve CJ has flow rate=21; tunnels lead to valves OF, YI, KD
Valve AX has flow rate=0; tunnels lead to valves DC, QE
Valve LW has flow rate=0; tunnels lead to valves AA, HT
Valve CQ has flow rate=18; tunnels lead to valves GL, XM
Valve KN has flow rate=0; tunnels lead to valves SZ, OU
Valve HS has flow rate=0; tunnels lead to valves UZ, BY
Valve RU has flow rate=0; tunnels lead to valves TK, FE
Valve SZ has flow rate=6; tunnels lead to valves WV, GA, BK, KE, KN
Valve AF has flow rate=0; tunnels lead to valves GL, EI
Valve YI has flow rate=0; tunnels lead to valves FE, CJ
Valve HT has flow rate=0; tunnels lead to valves LW, HK
Valve WV has flow rate=0; tunnels lead to valves SZ, HK
Valve TK has flow rate=0; tunnels lead to valves BY, RU
Valve GH has flow rate=0; tunnels lead to valves BM, SK
Valve CG has flow rate=0; tunnels lead to valves TN, SP
Valve AA has flow rate=0; tunnels lead to valves HY, UX, VQ, LW, BK
Valve SP has flow rate=0; tunnels lead to valves BY, CG
Valve XM has flow rate=0; tunnels lead to valves SK, CQ
Valve DN has flow rate=0; tunnels lead to valves NS, BY
Valve XH has flow rate=22; tunnels lead to valves YS, QU, UZ, DC
Valve KI has flow rate=20; tunnels lead to valves UW, KP
Valve OK has flow rate=0; tunnels lead to valves HK, GR
Valve YH has flow rate=0; tunnels lead to valves VQ, BM
Valve UZ has flow rate=0; tunnels lead to valves XH, HS
Valve KE has flow rate=0; tunnels lead to valves OH, SZ
Valve VQ has flow rate=0; tunnels lead to valves AA, YH
Valve QU has flow rate=0; tunnels lead to valves HK, XH
Valve WB has flow rate=0; tunnels lead to valves TN, ZX
Valve UW has flow rate=0; tunnels lead to valves KI, TN
Valve SD has flow rate=0; tunnels lead to valves NK, QN
Valve NS has flow rate=23; tunnels lead to valves EU, DN
Valve KD has flow rate=0; tunnels lead to valves BY, CJ";
$lineas = explode('
', $input);

$total = 0;
$_SESSION['grafo'] = array();
$valvulasPosibles = array();
$_SESSION['distancia'] = array();
$_SESSION['valvulasPosibles'] = array();

foreach($lineas as $line){
    $valve = explode(" ", $line);
    $flow = explode("=", $valve[4])[1];
    $flow = str_replace(';', '', $flow);
    
    if(count(explode("to valves ", $line)) == 1){
        $destinos = explode(", ", explode("to valve ", $line)[1]);
    }else{
        $destinos = explode(", ", explode("to valves ", $line)[1]);
    }

    $_SESSION['grafo'][$valve[1]] = array("rate" => intval($flow), "destinos" => $destinos);
    $_SESSION['valvulasPosibles'][] = $valve[1];
    if(intval($flow) != 0){
        $valvulasPosibles[] = $valve[1];
    }
}

echo "<pre>";
print_r($_SESSION['valvulasPosibles']);
echo "</pre>";
$tope = 0;
$indiceCola = 0;

function dameDistancia($origen, $destino){
    if(isset($_SESSION['distancia'][$origen][$destino])){
        return $_SESSION['distancia'][$origen][$destino];
    }else{
        $colita = array();
        $i_colita = 0;
        $visit = array();
        foreach($_SESSION['valvulasPosibles'] as $v){
            if($v != $origen)
                $visit[$v] = false;
            else
                $visit[$v] = true;
        }
        $_SESSION['distancia'][$origen][$origen] = 0;
        $colita[] = array(
            "actual" => $origen,
            "distancia" => 0
        );
        while($i_colita < count($colita)){
            $actual = $colita[$i_colita++];
            foreach($_SESSION['grafo'][$actual['actual']]['destinos'] as $d){
                $nuevo = $actual;
                $nuevo['distancia']++;
                $nuevo['actual'] = $d;
                if($visit[$nuevo['actual']] != true){
                    $visit[$nuevo['actual']] = true;
                    $_SESSION['distancia'][$origen][$nuevo['actual']] = $nuevo['distancia'];
                    if($nuevo['actual'] == $destino){
                        return $nuevo['distancia'];
                    }
                    $colita[] = $nuevo;
                }
            }
        }
    }
}

$cola[$tope++] = array(
    'ubicate' => 'AA',
    'elefante' => 'AA',
    'total' => 0,
    // 'acumulado' => 0,
    'minuto' => 0,
    'minutoEle' => 0,
    'valvulasFaltantes' => $valvulasPosibles,
    'faltan' => count($valvulasPosibles),
    'acumPorMin' => array()
);
for($i=0; $i<=42; $i++){
    $cola[$tope-1]['acumPorMin'][] = 0;//$i == 0 ? 1 : 0;
}
$max = -1;

$_SESSION['llamadas'] = 0;
$_SESSION['memorizado'] = array();
$_SESSION['configuracion'] = array();
function recursiva($yo){
    $hash = implode('.', $yo['acumPorMin']);
    if(isset($_SESSION['memorizado'][$hash])){
        return $_SESSION['memorizado'][$hash];
    }
    $_SESSION['llamadas']++;
    /// tenemos que visitar todos los hijos disponibles de "yo" y sacar el máximo de todas las opciones
    $hijos = $yo['valvulasFaltantes'];
    
    if($yo['faltan'] == 0){
        /// se acabo, regresa el total 
        $totalito = 0;
        $acum = 0;
        //foreach($actual['acumPorMin'] as $a){
        for($i=1; $i<=26; $i++){
            $acum += ($yo['acumPorMin'][$i]);
            $totalito += $acum; 
        }
        $_SESSION['memorizado'][$hash] = $totalito;
        return $totalito;
    }
    $maximo = 0;
    
    foreach($hijos as $destino){
        if($destino == '')
            continue;
        $clave = array_search($destino, $yo['valvulasFaltantes']);
        
        /// voy yo
        $nuevo = $yo;
        $distancia = dameDistancia($nuevo['ubicate'], $destino); /// tengo el tiempo en que me tardo en llegar
        $nuevo['minuto'] += $distancia + 1;
        $nuevo['ubicate'] = $destino;
        if($nuevo['minuto'] <= 26){
            /// elimino destino    
            $nuevo['valvulasFaltantes'][$clave] = '';
            $nuevo['faltan']--;
            $nuevo['acumPorMin'][$nuevo['minuto']+1] += $_SESSION['grafo'][$destino]['rate'];
            $desdeAqui = recursiva($nuevo);
            $maximo = max($maximo, $desdeAqui);
        }
        /// guardamos configuracion

        /// o va el elefante
        $nuevo = $yo;
        $distancia = dameDistancia($nuevo['elefante'], $destino);
        $nuevo['minutoEle'] += $distancia + 1;
        $nuevo['elefante'] = $destino;
        if($nuevo['minutoEle'] <= 26){
            /// elimino destino
            $nuevo['valvulasFaltantes'][$clave] = '';
            $nuevo['faltan']--;
            $nuevo['acumPorMin'][$nuevo['minutoEle']+1] += $_SESSION['grafo'][$destino]['rate'];
            $desdeAqui = recursiva($nuevo);
            $maximo = max($maximo, $desdeAqui);
        }

        
    }
    return $maximo;
}

$respuesta = recursiva(array(
    'ubicate' => 'AA',
    'elefante' => 'AA',
    'minuto' => 0,
    'minutoEle' => 0,
    'valvulasFaltantes' => $valvulasPosibles,
    'faltan' => count($valvulasPosibles),
    'acumPorMin' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
));
echo "Respuesta: $respuesta";
echo "<br>Llamadas: ".$_SESSION['llamadas'];
// ---------------------------------------------------------------
exit();

$limite = 26;
$visitados = array();
$visit2 = array();
while($indiceCola < $tope){
    $actual = $cola[$indiceCola++];
    // unset($cola[$indiceCola-10]);
    // echo "== Minute ".$actual['minuto']." ==<br>";
    // echo "actual:";
    // echo "<pre>";
    // print_r($actual);
    // echo "</pre>";
    
    if(max($actual['minuto'], $actual['minutoEle']) >= $limite){
        $totalito = 0;
        $acum = 0;
        //foreach($actual['acumPorMin'] as $a){
        for($i=1; $i<=$limite; $i++){
            $acum += ($actual['acumPorMin'][$i]);
            $totalito += $acum; 
        }
         if($totalito == -1){
            echo "<pre>";
            print_r($actual);
            echo "</pre>";
            echo $actual['total'];
            echo "... $totalito<br>";
            //exit();
            $acum = 0;
            $totalito = 0;
            
            for($i=1; $i<=$limite; $i++){
                $ele = '';
            $yo = '';
                $acum += $actual['acumPorMin'][$i];
                $totalito += $acum;
                if(isset($actual['donde'][0][$i])){
                    $yo = $actual['donde'][0][$i];
                }
                if(isset($actual['donde'][1][$i])){
                    $ele = $actual['donde'][1][$i];
                }
                echo "$i: $acum, totalito: $totalito---$yo, $ele<br>";
            }
        }
        $max = max($max, $totalito);
        continue;
    }
    $ubicate = array();
    $tiempos = array();
    $ubicate[] = $actual['ubicate'];
    $ubicate[] = $actual['elefante'];
    $tiempos[] = $actual['minuto'];
    $tiempos[] = $actual['minutoEle'];
    array_multisort($ubicate, $tiempos);
    /// si estamos en un lugar previo en misma posicion (espejo) se descarta
    $visita = implode("-", $ubicate) . ":" . implode("-", $tiempos)."_".implode("-", $actual['valvulasFaltantes']);
    if(!isset($visit2[$visita])){
        $visit2[$visita] = true;
    }else{
        continue;
    }
    
    if($actual['faltan'] > 0){
        foreach($actual['valvulasFaltantes'] as $vf=>$v){
            foreach($actual['valvulasFaltantes'] as $jvf=>$jv){
                if($jvf == $vf) continue;
                if($v != '' && $jv != ''){
                    $nuevo = $actual;
                    /// tenemos que llegar a la $v, pero no se cuanto tiempo me tomará
                    $distancia = dameDistancia($grafo, $nuevo['ubicate'], $v); /// tengo el tiempo en que me tardo en llegar
                    $nuevo['minuto'] += $distancia + 1;
                    $nuevo['ubicate'] = $v;
                    // $nuevo['donde'][0][$nuevo['minuto']-1] = $v; // yo ando aca
                    if($nuevo['minuto'] <= $limite){
                        /// elimino destino
                        $clave = array_search($nuevo['ubicate'], $nuevo['valvulasFaltantes']);
                        $nuevo['valvulasFaltantes'][$clave] = '';
                        unset($nuevo['valvulasFaltantes'][$clave]);
                        $nuevo['faltan']--;
                        $nuevo['acumPorMin'][$nuevo['minuto']+1] += $grafo[$v]['rate'];
                        $visit = $nuevo['ubicate'] . $nuevo['elefante'] . ($nuevo['minuto'] * $nuevo['minutoEle']);
                        $visit = implode("-", $nuevo['acumPorMin']);
                        if(!isset($visitados[$visit])){
                            // echo "Yo me voy -> ";
                            // echo "yo: ".$nuevo['ubicate'].", ele: ".$nuevo['elefante']."<br>";
                            // echo "<pre>";
                            // print_r($nuevo);
                            // echo "</pre>";
                            $cola[$tope++] = $nuevo; /// solo yo sin elefante
                            $visitados[$visit] = true;

                            // foreach($nuevo['valvulasFaltantes'] as $jvf=>$jv){
                            //     if($jv == '') continue;
                            //     $nuelefante = $nuevo;
                            //     $distancia2 = dameDistancia($grafo, $nuelefante['elefante'], $jv);
                            //     $nuelefante['minutoEle'] += $distancia2 + 1;
                            //     $nuelefante['elefante'] = $jv;
                            //     // $nuevo['donde'][1][$nuevo['minutoEle']-1] = $jv; // elefante aca anda
                            //     if($nuelefante['minutoEle'] <= $limite){
                            //         // elimino destino
                            //         $clave = array_search($nuelefante['elefante'], $nuelefante['valvulasFaltantes']);
                            //         $nuelefante['valvulasFaltantes'][$clave] = '';
                            //         unset($nuelefante['valvulasFaltantes'][$clave]);
                            //         $nuelefante['faltan']--;
                            //         $nuelefante['acumPorMin'][$nuelefante['minutoEle']+1] += $grafo[$jv]['rate'];
                            //         // $visit = $nuevo['ubicate'] . $nuevo['elefante'] . ($nuevo['minuto'] * $nuevo['minutoEle']);
                            //         $visit = implode("-", $nuelefante['acumPorMin']);
                            //         if(!isset($visitados[$visit])){
                            //             echo "me voy con elefante-> ";
                            //             echo "yo: ".$nuelefante['ubicate'].", ele: ".$nuelefante['elefante']."<br>";
                            //             // echo "<pre>";
                            //             // print_r($nuevo);
                            //             // echo "</pre>";
                            //             $cola[$tope++] = $nuelefante; /// juntos
                            //             $visitados[$visit] = true;
                            //         }
                            //     }
                            // }
                        }
                    }
                    $distancia2 = dameDistancia($grafo, $nuevo['elefante'], $jv);
                    $nuevo['minutoEle'] += $distancia2 + 1;
                    $nuevo['elefante'] = $jv;
                    // $nuevo['donde'][1][$nuevo['minutoEle']-1] = $jv; // elefante aca anda
                    if($nuevo['minutoEle'] <= $limite && $nuevo['minuto'] <= $limite){
                        // elimino destino
                        $clave = array_search($nuevo['elefante'], $nuevo['valvulasFaltantes']);
                        $nuevo['valvulasFaltantes'][$clave] = '';
                        $nuevo['faltan']--;
                        $nuevo['acumPorMin'][$nuevo['minutoEle']+1] += $grafo[$jv]['rate'];
                        $visit = $nuevo['ubicate'] . $nuevo['elefante'] . ($nuevo['minuto'] * $nuevo['minutoEle']);
                        $visit = implode("-", $nuevo['acumPorMin']);
                        if(!isset($visitados[$visit])){
                            // echo "me voy con elefante-> ";
                            // echo "yo: ".$nuevo['ubicate'].", ele: ".$nuevo['elefante']."<br>";
                            // echo "<pre>";
                            // print_r($nuevo);
                            // echo "</pre>";
                            $cola[$tope++] = $nuevo; /// juntos
                            $visitados[$visit] = true;
                        }
                    }

                    /// el elefante solo sin mi
                    $nuevo['ubicate'] = $actual['ubicate'];
                    $nuevo['minuto'] -= ($distancia + 1); 
                    $nuevo['faltan'] = $actual['faltan']; /// restauro cuantos faltan
                    $nuevo['valvulasFaltantes'] = $actual['valvulasFaltantes']; /// restauro valvulas
                    $nuevo['acumPorMin'] = $actual['acumPorMin']; /// restauro acumulados
                    // $nuevo['donde'] = $actual['donde'];
                    // $nuevo['donde'][1][$nuevo['minutoEle']-1] = $jv; // elefante aca anda
                    if($nuevo['minutoEle'] <= $limite){
                        // elimino destino del elefante de nuevo
                        $clave = array_search($nuevo['elefante'], $nuevo['valvulasFaltantes']);
                        $nuevo['valvulasFaltantes'][$clave] = '';
                        $nuevo['faltan']--;
                        $nuevo['acumPorMin'][$nuevo['minutoEle']+1] += $grafo[$jv]['rate'];
                        $visit = $nuevo['ubicate'] . $nuevo['elefante'] . ($nuevo['minuto'] * $nuevo['minutoEle']);
                        $visit = implode("-", $nuevo['acumPorMin']);
                        if(!isset($visitados[$visit]) && $nuevo['ubicate'] != 'AA'){
                            // echo "se va elefante sin mi :c->";
                            // echo "yo: ".$nuevo['ubicate'].", ele: ".$nuevo['elefante']."<br>";
                            // echo "<pre>";
                            // print_r($nuevo);
                            // echo "</pre>";
                            $cola[$tope++] = $nuevo; /// solo el elefante
                            $visitados[$visit] = true;
                        }
                    }
                    $cola[$tope++] = $nuevo;
                }
            }
            
        }
    }// else{
        $nuevo = $actual;
        $diff = $limite - max($actual['minuto'], $actual['minutoEle']);
        $nuevo['minuto'] += $diff;
        $nuevo['minutoEle'] += $diff;
        // if(!isset($visitados[$visit])){
            // $nuevo['total'] += ($nuevo['acumulado']*$diff);
            $cola[$tope++] = $nuevo;
            // $visitados[$visit] = true;
        // }
     //}
    
        // echo "nos esperamos los $limite min<br>";
    // //}
    if($indiceCola > 20000)
            break;
    if($indiceCola > 100000){
        echo "lim.";
        $renova = array();
        for($i=$indiceCola; $i<$tope; $i++){
            $renova[] = $cola[$i];
        }
        unset($cola);
        $cola = $renova;
        unset($renova);
        $indiceCola = 0;
        $tope = count($cola);
    }
    // echo "<br><br>";
    
}

echo "tope: $tope, indiceCola: $indiceCola<br>";
echo "...".count($cola)."<br>";//</bre>;
echo count($visitados);
echo "<pre>";
//  print_r($cola[$indiceCola-1]);
echo "</pre>";
// echo "<br>Lineas: ".count($lineas)."<br>";

// echo "<br><br>primera linea: ".$lineas[0]."<br>";
// echo "ultima linea: ".$lineas[count($lineas)-1]."<br>";

echo "<hr><hr>ya";
echo "<br>Respuesta: " . ($max);

