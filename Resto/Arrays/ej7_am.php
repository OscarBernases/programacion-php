<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ7 Arrays Multidimensionales - Matriz traspuesta</title>
</head>
<body>
<?php
    function mostrarMatriz($titulo, $matriz) {
        echo "<h3>{$titulo}</h3>";
        echo "<table border='1'>";
        foreach ($matriz as $fila) {
            echo "<tr>";
            foreach ($fila as $valor) {
                echo "<td>{$valor}</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }

    // Matriz de 3 filas x 4 columnas
    $matriz = array(
        array(1, 2, 3, 4),
        array(5, 6, 7, 8),
        array(9, 10, 11, 12)
    );

    $filas = count($matriz);
    $columnas = count($matriz[0]);

    // La traspuesta intercambia filas por columnas: resultará de 4 filas x 3 columnas
    $traspuesta = array();
    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            $traspuesta[$j][$i] = $matriz[$i][$j];
        }
    }

    mostrarMatriz("Matriz original (3x4)", $matriz);
    mostrarMatriz("Matriz traspuesta (4x3)", $traspuesta);
?>
</body>
</html>
