<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ6 Bucles – Simulador de ahorro </title>
</head>
<body>
<?php
    $capital = 1000;
    $interes = 5;
    $anios = 5;

    $saldo = $capital;

    echo "Capital inicial: {$capital} €<br><br>";

    for ($anio = 1; $anio <= $anios; $anio++) {
        // Interés compuesto: cada año el interés se aplica sobre el capital ya acumulado
        $saldo = $saldo * (1 + $interes / 100);

        // number_format con "." como decimal y sin separador de miles, igual que la salida del enunciado
        echo "Año {$anio}: " . number_format($saldo, 2, ".", "") . " €<br>";
    }

    echo "<br>Capital final: " . number_format($saldo, 2, ".", "") . " €";
?>
</body>
</html>
