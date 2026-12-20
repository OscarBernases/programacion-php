<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ4 - Arrays Asociativos (notas PHP)</title>
</head>
<body>
<?php
    $notas = array(
        "Ana" => 7.5,
        "Luis" => 4.2,
        "Alba" => 9.1,
        "Pedro" => 5.8,
        "Lucía" => 6.7,
        "Carlos" => 3.9
    );

    $aprobado = 5; // nota mínima para aprobar

    $notaMaxima = max($notas);
    $notaMinima = min($notas);
    $media = array_sum($notas) / count($notas);

    // h) Dos arrays nuevos: aprobados y suspensos (se recorre una sola vez)
    $aprobados = array();
    $suspensos = array();
    foreach ($notas as $alumno => $nota) {
        if ($nota >= $aprobado) {
            $aprobados[$alumno] = $nota;
        } else {
            $suspensos[$alumno] = $nota;
        }
    }

    $totalAprobados = count($aprobados);
    $totalSuspensos = count($suspensos);
    $porcentajeAprobados = $totalAprobados / count($notas) * 100;

    // a) y b)
    echo "<h3>a) Alumno con mayor nota</h3>";
    echo implode(", ", array_keys($notas, $notaMaxima)) . " ({$notaMaxima})";

    echo "<h3>b) Alumno con menor nota</h3>";
    echo implode(", ", array_keys($notas, $notaMinima)) . " ({$notaMinima})";

    // c)
    echo "<h3>c) Nota media</h3>";
    echo number_format($media, 2);

    // d)
    echo "<h3>d) Aprobados y suspensos</h3>";
    echo "Aprobados: {$totalAprobados}<br>";
    echo "Suspensos: {$totalSuspensos}";

    // e)
    echo "<h3>e) Alumnos con nota superior a la media</h3>";
    echo "<ul>";
    foreach ($notas as $alumno => $nota) {
        if ($nota > $media) {
            echo "<li>{$alumno} ({$nota})</li>";
        }
    }
    echo "</ul>";

    // f) arsort ordena por valor de mayor a menor manteniendo las claves
    echo "<h3>f) Listado de mayor a menor nota</h3>";
    $ordenadas = $notas;
    arsort($ordenadas);
    echo "<ol>";
    foreach ($ordenadas as $alumno => $nota) {
        echo "<li>{$alumno}: {$nota}</li>";
    }
    echo "</ol>";

    // g)
    echo "<h3>g) Porcentaje de aprobados</h3>";
    echo number_format($porcentajeAprobados, 2) . " %";

    // h)
    echo "<h3>h) Arrays \$aprobados y \$suspensos</h3>";
    echo "Aprobados: ";
    print_r($aprobados);
    echo "<br>Suspensos: ";
    print_r($suspensos);
?>
</body>
</html>
