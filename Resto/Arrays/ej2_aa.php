<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ2 - Arrays Asociativos (notas Bases de Datos)</title>
</head>
<body>
<?php
    $notas = array(
        "Óscar" => 8.5,
        "Mario" => 6.0,
        "Kenneth" => 7.25,
        "Alfonso" => 4.5,
        "Ayman" => 9.0
    );

    $notaMaxima = max($notas);
    $notaMinima = min($notas);

    // array_keys con un segundo parámetro devuelve TODAS las claves con ese valor (por si hay empates)
    $alumnosMaximo = array_keys($notas, $notaMaxima);
    $alumnosMinimo = array_keys($notas, $notaMinima);

    $media = array_sum($notas) / count($notas);

    echo "<h3>Notas de Bases de Datos</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Alumno</th><th>Nota</th></tr>";
    foreach ($notas as $alumno => $nota) {
        echo "<tr><td>{$alumno}</td><td>{$nota}</td></tr>";
    }
    echo "</table>";

    echo "<h3>Resultados</h3>";
    echo "Alumno con mayor nota: " . implode(", ", $alumnosMaximo) . " ({$notaMaxima})<br>";
    echo "Alumno con menor nota: " . implode(", ", $alumnosMinimo) . " ({$notaMinima})<br>";
    echo "Nota media: " . number_format($media, 2) . "<br>";
?>
</body>
</html>
