<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ6 Arrays Multidimensionales - Suma y producto de matrices</title>
</head>
<body>
<?php
    // Muestra una matriz cuadrada en una tabla con un título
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

    $a = array(
        array(1, 2, 3),
        array(4, 5, 6),
        array(7, 8, 9)
    );

    $b = array(
        array(9, 8, 7),
        array(6, 5, 4),
        array(3, 2, 1)
    );

    $n = 3;
    $suma = array();
    $producto = array();

    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {

            // a) Suma: elemento a elemento
            $suma[$i][$j] = $a[$i][$j] + $b[$i][$j];

            // b) Producto: fila i de A por columna j de B (se necesita un tercer bucle k)
            $producto[$i][$j] = 0;
            for ($k = 0; $k < $n; $k++) {
                $producto[$i][$j] = $producto[$i][$j] + $a[$i][$k] * $b[$k][$j];
            }
        }
    }

    mostrarMatriz("Matriz A", $a);
    mostrarMatriz("Matriz B", $b);
    mostrarMatriz("A + B", $suma);
    mostrarMatriz("A x B", $producto);
?>
</body>
</html>
