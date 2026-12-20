<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ8 Bucles – Conversor Decimal a base n </title>
</head>
<body>
<?php
    // En el enunciado vienen como texto; se convierten a entero para poder operar
    $num = "48";
    $base = "8";

    $num = (int) $num;
    $base = (int) $base;

    // Primero la base pedida y después las de ejemplo (sin repetir ninguna)
    $basesAMostrar = array_unique([$base, 2, 4, 6]);

    foreach ($basesAMostrar as $b) {

        if ($b < 2 || $b > 9) {
            echo "La base {$b} no es válida (debe estar entre 2 y 9)<br>";
            continue;
        }

        // Divisiones sucesivas entre la base: los restos, de abajo a arriba, son los dígitos
        $resultado = "";
        $cociente = $num;

        while ($cociente > 0) {
            $resultado = ($cociente % $b) . $resultado;
            $cociente = intdiv($cociente, $b);
        }

        if ($resultado === "") {
            $resultado = "0";
        }

        // En la salida del enunciado el binario aparece completado a 8 dígitos (00110000)
        if ($b == 2) {
            $resultado = str_pad($resultado, 8, "0", STR_PAD_LEFT);
        }

        echo "Numero {$num} en base {$b} = {$resultado}<br>";
    }
?>
</body>
</html>
