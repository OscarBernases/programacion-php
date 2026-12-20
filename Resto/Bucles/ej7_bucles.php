<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title> EJ7 Bucles – Conversor decimal a binario </title>
</head>
<body>
<?php
    $num = 168;

    // Además del número del enunciado se prueban los casos límite de la salida de ejemplo
    $pruebas = [$num, 128, 127, 1, 2, 0];

    foreach ($pruebas as $numero) {

        // Divisiones sucesivas entre 2: los restos, leídos de abajo a arriba, forman el binario.
        // Cada resto se coloca DELANTE de lo ya calculado, así no hace falta invertir la cadena.
        $binario = "";
        $cociente = $numero;

        while ($cociente > 0) {
            $resto = $cociente % 2;
            $binario = $resto . $binario;
            $cociente = intdiv($cociente, 2);
        }

        // Caso especial: el 0 no entra en el while y la cadena quedaría vacía
        if ($binario === "") {
            $binario = "0";
        }

        echo "Numero {$numero} en binario = {$binario}<br><br>";
    }
?>
</body>
</html>
