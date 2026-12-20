<?php
// Funciones de fichero2.php, fichero4.php y fichero7.php
// (funciones.php es la de los ejercicios 1, 3, 5 y 6)

function limpiarCampos($campo) {
  $campo = trim($campo);
  $campo = stripslashes($campo);
  $campo = htmlspecialchars($campo);
  return $campo;
}

// Guarda al final de alumnos2.txt una línea con los campos separados por ##
function guardarAlumno2($nombre, $apellido1, $apellido2, $fecha, $localidad) {

  // El input date manda aaaa-mm-dd y el fichero guarda dd/mm/aaaa
  $fechaFormateada = date("d/m/Y", strtotime($fecha));

  $linea = $nombre . "##" . $apellido1 . "##" . $apellido2 . "##" . $fechaFormateada . "##" . $localidad . "\n";

  $fichero = fopen("alumnos2.txt", "a");
  fwrite($fichero, $linea);
  fclose($fichero);

  echo "Alumno añadido correctamente.";
}

// Convierte una línea del fichero en una fila de la tabla
function mostrarAlumno2($linea) {

  // explode corta la línea cada vez que encuentra ##
  $campos = explode("##", trim($linea));

  echo "<tr>";
  echo "<td>{$campos[0]}</td>";
  echo "<td>{$campos[1]}</td>";
  echo "<td>{$campos[2]}</td>";
  echo "<td>{$campos[3]}</td>";
  echo "<td>{$campos[4]}</td>";
  echo "</tr>";
}

// Copia, renombra o borra un fichero según la operación elegida
function operarFichero($origen, $destino, $operacion) {

  // En las tres operaciones el fichero origen tiene que existir
  if (!file_exists($origen)) {
    echo "Error: el fichero origen {$origen} no existe.";
    return;
  }

  if ($operacion == "borrar") {
    unlink($origen);
    echo "Fichero {$origen} borrado correctamente.";
    return;
  }

  // Copiar y renombrar necesitan destino
  if ($destino == "") {
    echo "Error: debes indicar el fichero destino.";
    return;
  }

  // Si la carpeta del destino no existe se crea (true = también las carpetas intermedias)
  $carpeta = dirname($destino);
  if (!is_dir($carpeta)) {
    mkdir($carpeta, 0777, true);
  }

  if ($operacion == "copiar") {
    copy($origen, $destino);
    echo "Fichero copiado correctamente en {$destino}.";
  } else {
    rename($origen, $destino);
    echo "Fichero renombrado correctamente a {$destino}.";
  }
}

?>
