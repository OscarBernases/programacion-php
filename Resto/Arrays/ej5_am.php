<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ5 Arrays Multidimensionales - Máximos y promedios por fila</title>
</head>
<body>
<?php
    $filas = 3;
    $columnas = 3;
    $matriz = array();
    $maximos = array();
    $promedios = array();

    // Matriz 3x3 con números aleatorios
    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            $matriz[$i][$j] = rand(1, 100);
        }
    }

    // Por cada fila: su valor máximo y su promedio
    for ($i = 0; $i < $filas; $i++) {
        $maximos[$i] = max($matriz[$i]);
        $promedios[$i] = array_sum($matriz[$i]) / $columnas;
    }

    echo "<h3>Matriz</h3>";
    echo "<table border='1'>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>{$matriz[$i][$j]}</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    echo "<h3>Máximo y promedio de cada fila</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Fila</th><th>Máximo</th><th>Promedio</th></tr>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr><td>" . ($i + 1) . "</td><td>{$maximos[$i]}</td><td>" . number_format($promedios[$i], 2) . "</td></tr>";
    }
    echo "</table>";
?>
</body>
</html>
