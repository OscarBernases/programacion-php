<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ4 Arrays Multidimensionales - Elemento mayor</title>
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

    echo "<table border='1'>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>{$matriz[$i][$j]}</td>";
        }
        echo "</tr>";
    }
    echo "</table><br>";

    // Se parte del primer elemento (no de 0) para que funcione también con números negativos
    $mayor = $matriz[0][0];
    $filaMayor = 0;
    $columnaMayor = 0;

    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            if ($matriz[$i][$j] > $mayor) {
                $mayor = $matriz[$i][$j];
                $filaMayor = $i;
                $columnaMayor = $j;
            }
        }
    }

    // +1 porque en el enunciado filas y columnas se numeran desde 1
    echo "Elemento Mayor {$mayor} – fila " . ($filaMayor + 1) . " columna " . ($columnaMayor + 1);
?>
</body>
</html>
