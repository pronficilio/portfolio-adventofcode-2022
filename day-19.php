<?php
session_start();
ini_set('max_execution_time', 5000);

$input = file_get_contents('inputs/day-19.txt');


$todosCostos = [];
$costo_maximo = ["ore" => 0, "clay" => 0, "obsidian" => 0];

$lineas = explode('
', $input);

foreach($lineas as $indice=>$line){
    // echo "\n$indice..";
    // if($indice < 17)
    //     continue;
    $ore = explode("Each ore robot costs ", $line)[1];
    $ore = explode(" ore", $ore)[0];
    $clay = explode("Each clay robot costs ", $line)[1];
    $clay = explode(" ore", $clay)[0];
    $obs = explode("Each obsidian robot costs ", $line)[1];
    $obs = explode("clay", $obs)[0];
    $obs = explode(" ", $obs);
    
    $geo = explode("Each geode robot costs ", $line)[1];
    $geo = explode("obsidian", $geo)[0];
    $geo = explode(" ", $geo);

    // echo "<br><br>ore: $ore, clay: $clay, obs: ".$obs[0]." ".$obs[3]." geo: ".$geo[0]." ".$geo[3];

    $costos = [
        "ore" => ["ore" => $ore, "clay" => 0, "obsidian" => 0],
        "clay" => ["ore" => $clay, "clay" => 0, "obsidian" => 0],
        "obsidian" => ["ore" => $obs[0], "clay" => $obs[3], "obsidian" => 0],
        "geode" => ["ore" => $geo[0], "clay" => 0, "obsidian" => $geo[3]]
    ];

    foreach ($costos as $v) {
        foreach (["ore", "clay", "obsidian"] as $x) {
            if ($v[$x] > $costo_maximo[$x]) {
                $costo_maximo[$x] = $v[$x];
            }
        }
    }

    $todosCostos[$indice + 1] = $costos;

    
    // $res = reactualsiva([1, 0, 0, 0], [1, 0, 0, 0], 1);
    // $_SESSION['memo'] = array();
    // echo "\nRes: $res\n\n";
    // $totalidad *= ($res);
    // $geo = explode("Each geode robot costs ", $line)[1];
    // $geo = explode(" clay", $ore)[0];
    // $geo = explode(" ", $obs);
}

function creaBicho($costos, $actual, $robot, $max_minutos) {
	$minuto = [];
	foreach (["ore", "clay", "obsidian"] as $x) {
		if ($actual["robots"][$x] > 0) {
			if ($actual["acum"][$x] >= $costos[$robot][$x]) {
				array_push($minuto, 0);
			} else {
				array_push($minuto, ceil(($costos[$robot][$x] - $actual["acum"][$x]) / $actual["robots"][$x]));
			}
		}
	}
	$minuto = max($minuto) + 1;

	if ($actual["minuto"] + $minuto > $max_minutos) {
		$acum = [];
		foreach (["ore", "clay", "obsidian", "geode"] as $x) {
			$acum[$x] = $actual["acum"][$x] + $actual["robots"][$x] * ($max_minutos - $actual["minuto"]);
		}
		return [
			"robots" => $actual["robots"],
			"minuto" => $max_minutos,
			"acum" => $acum,
		];
	}

	$acum = [];
	foreach (["ore", "clay", "obsidian"] as $x) {
		$acum[$x] = $actual["acum"][$x] + $actual["robots"][$x] * $minuto - $costos[$robot][$x];
	}
	$acum["geode"] = $actual["acum"]["geode"] + $actual["robots"]["geode"] * $minuto;
	$robots = $actual["robots"];
	$robots[$robot] += 1;

	return [
		"minuto" => $actual["minuto"] + $minuto,
		"acum" => $acum,
		"robots" => $robots,
	];
}

function max_geodes($costos, $max_minutos) {
	global $costo_maximo;

	$max = 0;
	$s = array();
	$v = array();
    $tope = 0;
	$s[$tope++] = [
		"minuto" => 0,
		"acum" => ["ore" => 0, "clay" => 0, "obsidian" => 0, "geode" => 0],
		"robots" => ["ore" => 1, "clay" => 0, "obsidian" => 0, "geode" => 0],
	];
	while ($tope) {
		$actual = $s[--$tope];
		if (!$actual)
			continue;
		if ($actual["minuto"] == $max_minutos) {
			if ($actual["acum"]["geode"] > $max)
				$max = $actual["acum"]["geode"];
			continue;
		}
		if (!isset($v[json_encode($actual)])) {
			$v[json_encode($actual)] = 1;
			$minutos_restantes = $max_minutos - $actual["minuto"];
			if ($max > $actual["acum"]["geode"] + $minutos_restantes * ($actual["robots"]["geode"] + $minutos_restantes/2))
				continue;
			if ($actual["robots"]["ore"] < $costo_maximo["ore"])
				$s[$tope++] = creaBicho($costos, $actual, "ore", $max_minutos);
			if ($actual["robots"]["clay"] < $costo_maximo["clay"])
				$s[$tope++] = creaBicho($costos, $actual, "clay", $max_minutos);
			if ($actual["robots"]["clay"] > 0 && $actual["robots"]["obsidian"] < $costo_maximo["obsidian"])
				$s[$tope++] = creaBicho($costos, $actual, "obsidian", $max_minutos);
			if ($actual["robots"]["obsidian"] > 0)
				$s[$tope++] = creaBicho($costos, $actual, "geode", $max_minutos);
		}
	}
	return $max;
}




$p1 = 0;
$p2 = 1;
foreach ($todosCostos as $id => $costos) {
	$p1 += $id * max_geodes($costos, 24);
	if ($id <= 3)
		$p2 *= max_geodes($costos, 32);
}
echo "Parte 1: $p1\n";
echo "Parte 2: $p2\n";