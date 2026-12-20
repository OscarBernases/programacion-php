<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ3 Arrays Multidimensionales - Matriz 3x5 por filas y por columnas</title>
</head>
<body>
<?php
    $matriz = array(
        array(2, 4, 6, 9, 7),
        array(8, 10, 12, 1, 12),
        array(14, 16, 88, 3, 15)
    );

    $filas = count($matriz);
    $columnas = count($matriz[0]);

    // Matriz tal cual
    echo "<table border='1'>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>{$matriz[$i][$j]}</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    // Recorrido por filas: se fija la fila y varía la columna
    echo "<h3>Recorrido por filas</h3>";
    for ($i = 0; $i < $filas; $i++) {
        $elementos = array();
        for ($j = 0; $j < $columnas; $j++) {
            $elementos[] = "(" . ($i + 1) . "," . ($j + 1) . ") = {$matriz[$i][$j]}";
        }
        echo implode(" - ", $elementos) . "<br>";
    }

    // Recorrido por columnas: se fija la columna y varía la fila (se invierte el orden de los bucles)
    echo "<h3>Recorrido por columnas</h3>";
    for ($j = 0; $j < $columnas; $j++) {
        $elementos = array();
        for ($i = 0; $i < $filas; $i++) {
            $elementos[] = "(" . ($i + 1) . "," . ($j + 1) . ") = {$matriz[$i][$j]}";
        }
        echo implode(" - ", $elementos) . "<br>";
    }
?>
</body>
</html>
