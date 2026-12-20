<?php
    include "Pokerldv_fun.php";

    // 1) Recoger los nombres de los jugadores (solo los que se han rellenado)
    $nombres = array();
    for ($i = 1; $i <= 8; $i++) {
        $nombre = trim($_POST["jugador" . $i] ?? "");
        if ($nombre != "") {
            $nombres[] = htmlspecialchars($nombre);
        }
    }
    $bote = $_POST["bote"] ?? 0;

    $error = "";
    if (count($nombres) < 4) {
        $error = "Se necesitan al menos 4 jugadores.";
    } elseif (!is_numeric($bote) || $bote <= 0) {
        $error = "El bote debe ser un número mayor que 0.";
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Póker Leonardo</title>
</head>
<body>
    <h1>Juego Póker Leonardo</h1>

    <?php
    if ($error != "") {
        echo "Error: {$error}";
    } else {
        // 2) Barajar y repartir 4 cartas a cada jugador
        $baraja = crearBaraja();
        shuffle($baraja);

        $manos = array();      // cartas de cada jugador
        $jugadas = array();    // número de jugada de cada jugador
        $mejorJugada = 0;

        for ($i = 0; $i < count($nombres); $i++) {
            $manos[$i] = repartirCartas($baraja);
            $jugadas[$i] = calcularJugada($manos[$i]);

            if ($jugadas[$i] > $mejorJugada) {
                $mejorJugada = $jugadas[$i];
            }
        }

        // 3) Ganadores: los que tienen la mejor jugada (si es mayor que 0)
        $ganadores = array();
        for ($i = 0; $i < count($nombres); $i++) {
            if ($mejorJugada > 0 && $jugadas[$i] == $mejorJugada) {
                $ganadores[] = $i;
            }
        }

        // 4) Premio total y premio de cada ganador
        $premioTotal = $bote * porcentajePremio($mejorJugada) / 100;
        $premioCadaUno = 0;
        if (count($ganadores) > 0) {
            $premioCadaUno = $premioTotal / count($ganadores);
        }

        // 5) Mostrar la tabla
        echo "<table border='1'>";
        echo "<tr><th>Jugador</th><th>Cartas</th><th>Jugada</th><th>Premio</th></tr>";

        for ($i = 0; $i < count($nombres); $i++) {
            $premio = 0;
            if (in_array($i, $ganadores)) {
                $premio = $premioCadaUno;
            }

            echo "<tr>";
            echo "<td>{$nombres[$i]}</td>";
            echo "<td>" . mostrarCartas($manos[$i]) . "</td>";
            echo "<td>" . nombreJugada($jugadas[$i]) . "</td>";
            echo "<td>" . number_format($premio, 2) . " €</td>";
            echo "</tr>";
        }
        echo "</table>";

        // 6) Resumen
        echo "<h3>Resultado</h3>";
        echo "Bote: " . number_format($bote, 2) . " €<br>";

        if (count($ganadores) == 0) {
            echo "Ningún jugador tiene jugada: no hay ganador.";
        } else {
            $nombresGanadores = array();
            foreach ($ganadores as $i) {
                $nombresGanadores[] = $nombres[$i];
            }
            echo "Jugada ganadora: " . nombreJugada($mejorJugada) . "<br>";
            echo "Ganador/es: " . implode(", ", $nombresGanadores) . "<br>";
            echo "Premio total repartido: " . number_format($premioTotal, 2) . " €";
        }
    }
    ?>

    <p><a href="pokerldv.html">Volver al formulario</a></p>
</body>
</html>
