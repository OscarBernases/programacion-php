<?php
/*
 * RETO RULETA LDV - funciones
 *
 * Los jugadores se guardan en jugadores.txt, una línea por jugador con los datos separados por #:
 *   dni#nombre#apellido1#apellido2#fecha#alias#saldo
 *
 * En PHP cada jugador es un array con esas 7 posiciones:
 *   [0] dni  [1] nombre  [2] apellido1  [3] apellido2  [4] fecha  [5] alias  [6] saldo
 */

function limpiarCampos($campo) {
  $campo = trim($campo);
  $campo = stripslashes($campo);
  $campo = htmlspecialchars($campo);
  return $campo;
}

// Lee el fichero y devuelve un array de jugadores (vacío si el fichero todavía no existe)
function leerJugadores() {
  $jugadores = array();

  if (file_exists("jugadores.txt")) {
    $lineas = file("jugadores.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lineas as $linea) {
      $jugadores[] = explode("#", $linea);
    }
  }
  return $jugadores;
}

// Escribe TODOS los jugadores en el fichero (se usa para añadir uno o para actualizar saldos)
function guardarJugadores($jugadores) {
  $texto = "";

  foreach ($jugadores as $jugador) {
    $texto = $texto . implode("#", $jugador) . "\n";
  }
  file_put_contents("jugadores.txt", $texto);
}

// Un DNI es válido si son 8 números y la letra correcta (número % 23 indica la letra)
function dniValido($dni) {
  if (!preg_match("/^[0-9]{8}[A-Z]$/", $dni)) {
    return false;
  }

  $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
  $numero = (int) substr($dni, 0, 8);

  return substr($letras, $numero % 23, 1) == substr($dni, 8, 1);
}

// Edad en años a partir de la fecha de nacimiento (aaaa-mm-dd)
function calcularEdad($fecha) {
  $nacimiento = new DateTime($fecha);
  $hoy = new DateTime();

  return $nacimiento->diff($hoy)->y;
}

// Puede jugar si es mayor de edad y su saldo es superior a 10 €
function puedeJugar($jugador) {
  return calcularEdad($jugador[4]) >= 18 && $jugador[6] > 10;
}

// Colores de la ruleta: el 0 es verde, los números de la lista son rojos y el resto negros
function colorNumero($numero) {
  $rojos = array(1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36);

  if ($numero == 0) {
    return "verde";
  } elseif (in_array($numero, $rojos)) {
    return "rojo";
  } else {
    return "negro";
  }
}

?>
