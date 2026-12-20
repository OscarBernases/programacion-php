<?php
/*
 * RETO 3 - PÓKER LEONARDO
 *
 * ANÁLISIS
 *  - Carta: texto de 3 caracteres = valor + palo + copia. Ejemplo "KT2" = K de tréboles (2ª copia).
 *    Valores: 1 (As), J, Q, K. Palos: C (corazones), D (diamantes), P (picas), T (tréboles).
 *    Es el nombre de la imagen (images/KT2.PNG). 4 valores x 4 palos x 2 copias = 32 cartas.
 *  - Jugada (de menor a mayor): 0 sin jugada, 1 pareja, 2 doble pareja, 3 trío, 4 póker.
 *  - Premio: póker 100% del bote, trío 70%, doble pareja 50%. Pareja y sin jugada no ganan.
 *    Si varios jugadores tienen la jugada más alta, se reparten el premio a partes iguales.
 */

// Crea las 32 cartas de la baraja
function crearBaraja() {
    $valores = array("1", "J", "Q", "K");
    $palos = array("C", "D", "P", "T");
    $copias = array("1", "2");

    $baraja = array();
    foreach ($valores as $valor) {
        foreach ($palos as $palo) {
            foreach ($copias as $copia) {
                $baraja[] = $valor . $palo . $copia;
            }
        }
    }
    return $baraja;
}

// Reparte 4 cartas a un jugador sacándolas de la baraja (así no se repiten entre jugadores)
function repartirCartas(&$baraja) {
    $cartas = array();
    for ($i = 0; $i < 4; $i++) {
        $cartas[] = array_pop($baraja);
    }
    return $cartas;
}

// Devuelve el número de jugada (0 a 4) de una mano de 4 cartas
function calcularJugada($cartas) {

    // Se cuenta cuántas veces aparece cada valor. Ej: K,K,J,1 => K=2, J=1, 1=1
    $repeticiones = array();
    foreach ($cartas as $carta) {
        $valor = substr($carta, 0, 1);

        if (isset($repeticiones[$valor])) {
            $repeticiones[$valor]++;
        } else {
            $repeticiones[$valor] = 1;
        }
    }

    // Cuántos valores aparecen 2 veces (para distinguir pareja de doble pareja)
    $parejas = 0;
    foreach ($repeticiones as $veces) {
        if ($veces == 2) {
            $parejas++;
        }
    }

    $maximo = max($repeticiones);

    if ($maximo == 4) {
        return 4;
    } elseif ($maximo == 3) {
        return 3;
    } elseif ($parejas == 2) {
        return 2;
    } elseif ($parejas == 1) {
        return 1;
    } else {
        return 0;
    }
}

function nombreJugada($jugada) {
    $nombres = array("Sin jugada", "Pareja", "Doble pareja", "Trío", "Póker");
    return $nombres[$jugada];
}

// Devuelve el % del bote que se lleva cada jugada
function porcentajePremio($jugada) {
    $porcentajes = array(0, 0, 50, 70, 100);
    return $porcentajes[$jugada];
}

// Devuelve el código HTML de las 4 imágenes de la mano.
// Si falta alguna imagen se ve el texto alternativo (alt).
function mostrarCartas($cartas) {
    $html = "";
    foreach ($cartas as $carta) {
        $html = $html . "<img src=\"images/{$carta}.PNG\" alt=\"{$carta}\" width=\"60\"> ";
    }
    return $html;
}

?>
