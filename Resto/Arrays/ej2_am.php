<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ2 Arrays Multidimensionales - Suma por filas y columnas</title>
</head>
<body>
<?php
    $filas = 3;
    $columnas = 3;
    $matriz = array();

    $multiplo = 2;
    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            $matriz[$i][$j] = $multiplo;
            $multiplo = $multiplo + 2;
        }
    }

    // Dos arrays para las sumas, inicializados a 0
    $sumaFilas = array_fill(0, $filas, 0);
    $sumaColumnas = array_fill(0, $columnas, 0);

    // Un único recorrido de la matriz acumula las dos sumas a la vez
    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            $sumaFilas[$i] = $sumaFilas[$i] + $matriz[$i][$j];
            $sumaColumnas[$j] = $sumaColumnas[$j] + $matriz[$i][$j];
        }
    }

    echo "<table border='1'>";
    echo "<tr><th></th><th>Col 1</th><th>Col 2</th><th>Col 3</th></tr>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr><th>Fila " . ($i + 1) . "</th>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>{$matriz[$i][$j]}</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    echo "<h3>SUMA POR FILAS:</h3>";
    foreach ($sumaFilas as $suma) {
        echo "{$suma}<br>";
    }

    echo "<h3>SUMA POR COLUMNAS:</h3>";
    echo implode(" &nbsp; ", $sumaColumnas);
?>
</body>
</html>
