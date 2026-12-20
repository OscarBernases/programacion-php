<?php
// Funciones de bolsa3.php, bolsa4.php, bolsa5.php y bolsa6.php
// (funciones.php es la de bolsa1.php y bolsa2.php)

function limpiarCampos($campo) {
  $campo = trim($campo);
  $campo = stripslashes($campo);
  $campo = htmlspecialchars($campo);
  return $campo;
}

// Convierte un número en formato español (1.105.730 o 74,46) a número de PHP
function convertirNumero($texto) {
  $texto = str_replace(".", "", $texto);   // se quita el punto de los miles
  $texto = str_replace(",", ".", $texto);  // la coma decimal pasa a punto
  return (float) $texto;
}

// Devuelve un array con el nombre de todos los valores (se salta la línea de cabecera)
function obtenerNombres($fichero) {
  $lineas = file($fichero);
  $nombres = array();

  for ($i = 1; $i < count($lineas); $i++) {
    $nombres[] = trim(substr($lineas[$i], 0, 23));
  }
  return $nombres;
}

// Devuelve la línea del valor buscado o false si no está
function buscarLinea($fichero, $nombre) {
  $lineas = file($fichero);

  for ($i = 1; $i < count($lineas); $i++) {
    if (trim(substr($lineas[$i], 0, 23)) == $nombre) {
      return $lineas[$i];
    }
  }
  return false;
}

// Devuelve un dato de una línea. Las posiciones son las mismas de funciones.php
function obtenerDato($linea, $campo) {
  switch ($campo) {
    case "ultimo": return trim(substr($linea, 23, 9));
    case "varpor": return trim(substr($linea, 32, 8));
    case "var":    return trim(substr($linea, 40, 8));
    case "acanio": return trim(substr($linea, 48, 12));
    case "max":    return trim(substr($linea, 60, 8));
    case "min":    return trim(substr($linea, 68, 9));
    case "vol":    return trim(substr($linea, 77, 13));
    case "capit":  return trim(substr($linea, 90, 9));
  }
  return "";
}

// Suma un campo de todos los valores (ej. total de capitalización)
function sumarCampo($fichero, $campo) {
  $lineas = file($fichero);
  $total = 0;

  for ($i = 1; $i < count($lineas); $i++) {
    $total = $total + convertirNumero(obtenerDato($lineas[$i], $campo));
  }
  return $total;
}

// Cuenta cuántos valores suben (>0), bajan (<0) o no varían (=0) según Var. %
function contarVariaciones($fichero, $tipo) {
  $lineas = file($fichero);
  $contador = 0;

  for ($i = 1; $i < count($lineas); $i++) {
    $variacion = convertirNumero(obtenerDato($lineas[$i], "varpor"));

    if ($tipo == "suben" && $variacion > 0) {
      $contador++;
    }
    if ($tipo == "bajan" && $variacion < 0) {
      $contador++;
    }
    if ($tipo == "iguales" && $variacion == 0) {
      $contador++;
    }
  }
  return $contador;
}

// Devuelve el nombre y el dato (como viene en el fichero) del valor con el MAYOR
// o MENOR dato de un campo. $tipo vale "max" o "min"
function buscarExtremo($fichero, $campo, $tipo) {
  $lineas = file($fichero);

  // Se empieza con el primer valor y se va comparando con el resto
  $mejorLinea = $lineas[1];
  $mejorNumero = convertirNumero(obtenerDato($lineas[1], $campo));

  for ($i = 2; $i < count($lineas); $i++) {
    $numero = convertirNumero(obtenerDato($lineas[$i], $campo));

    if (($tipo == "max" && $numero > $mejorNumero) || ($tipo == "min" && $numero < $mejorNumero)) {
      $mejorNumero = $numero;
      $mejorLinea = $lineas[$i];
    }
  }

  $nombre = trim(substr($mejorLinea, 0, 23));
  $dato = obtenerDato($mejorLinea, $campo);
  return "{$nombre} ({$dato})";
}

?>
