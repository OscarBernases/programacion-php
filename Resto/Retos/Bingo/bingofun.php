<?php
/*
 * RETO 1 - BINGO
 *
 * ANÁLISIS (Fase 1)
 *  - Bombo: array con los números del 1 al 60 mezclados. Las bolas se sacan en orden.
 *  - Bolas extraídas: array donde se van guardando los números que salen.
 *  - Cartón: array con 15 números distintos y ordenados (se muestran en 3 filas de 5).
 *  - Jugador: array con su nombre y un array de 3 cartones.
 *  - Gana el primer jugador que tiene los 15 números de uno de sus cartones entre las bolas extraídas.
 *    Si en la misma bola completan cartón varios jugadores, ganan todos.
 */

// Crea un cartón: se mezclan los 60 números, se cogen 15 y se ordenan
function crearCarton() {
    $numeros = range(1, 60);
    shuffle($numeros);

    $carton = array_slice($numeros, 0, 15);
    sort($carton);

    return $carton;
}

// Crea un jugador con su nombre y 3 cartones
function crearJugador($nombre) {
    $cartones = array();
    for ($i = 0; $i < 3; $i++) {
        $cartones[] = crearCarton();
    }

    $jugador = array("nombre" => $nombre, "cartones" => $cartones);
    return $jugador;
}

// Un cartón está completo si sus 15 números están todos en las bolas extraídas.
// array_intersect devuelve los números que están en los dos arrays.
function cartonCompleto($carton, $extraidas) {
    $aciertos = count(array_intersect($carton, $extraidas));

    if ($aciertos == 15) {
        return true;
    } else {
        return false;
    }
}

// Pinta un cartón en una tabla de 3 filas x 5 columnas.
// Los números que ya han salido se ponen en negrita y entre corchetes.
function mostrarCarton($carton, $extraidas) {
    echo "<table border='1'>";

    for ($i = 0; $i < 15; $i++) {
        // Cada 5 números empieza una fila nueva
        if ($i % 5 == 0) {
            echo "<tr>";
        }

        if (in_array($carton[$i], $extraidas)) {
            echo "<td><b>[{$carton[$i]}]</b></td>";
        } else {
            echo "<td>{$carton[$i]}</td>";
        }

        if ($i % 5 == 4) {
            echo "</tr>";
        }
    }

    echo "</table>";
}

?>
