<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ1 Arrays Multidimensionales - Matriz 3x3</title>
</head>
<body>
<?php
    $filas = 3;
    $columnas = 3;
    $matriz = array();

    // Se rellena con los sucesivos múltiplos de 2: 2, 4, 6, 8...
    $multiplo = 2;
    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            $matriz[$i][$j] = $multiplo;
            $multiplo = $multiplo + 2;
        }
    }

    echo "<table border='1'>";
    echo "<tr><th></th>";
    for ($j = 0; $j < $columnas; $j++) {
        echo "<th>Col " . ($j + 1) . "</th>";
    }
    echo "</tr>";

    for ($i = 0; $i < $filas; $i++) {
        echo "<tr><th>Fila " . ($i + 1) . "</th>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>{$matriz[$i][$j]}</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
?>
</body>
</html>
