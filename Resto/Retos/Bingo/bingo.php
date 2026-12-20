<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reto 1 - Bingo</title>
</head>
<body>
    <h1>Juego del Bingo</h1>
    <p>4 jugadores con 3 cartones de 15 números cada uno. Bombo con 60 bolas.</p>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    <input type="submit" value="Jugar una partida">
    </form>

    <?php
    include "bingofun.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        // 1) Preparar la partida: 4 jugadores y el bombo mezclado
        $nombres = array("Jugador 1", "Jugador 2", "Jugador 3", "Jugador 4");
        $jugadores = array();
        foreach ($nombres as $nombre) {
            $jugadores[] = crearJugador($nombre);
        }

        $bombo = range(1, 60);
        shuffle($bombo);

        // 2) Jugar: se saca una bola cada vez hasta que algún cartón se completa
        $extraidas = array();
        $ganadores = array();   // cada ganador se guarda como texto "Jugador 2 (cartón 1)"

        foreach ($bombo as $bola) {
            $extraidas[] = $bola;

            foreach ($jugadores as $jugador) {
                foreach ($jugador["cartones"] as $numCarton => $carton) {
                    if (cartonCompleto($carton, $extraidas)) {
                        $ganadores[] = $jugador["nombre"] . " (cartón " . ($numCarton + 1) . ")";
                    }
                }
            }

            // Si ya hay ganador/es se termina la partida
            if (count($ganadores) > 0) {
                break;
            }
        }

        // 3) Mostrar el resultado
        echo "<h2>Resultado</h2>";
        echo "Bolas extraídas: " . count($extraidas) . "<br>";
        echo "Ganador/es: " . implode(", ", $ganadores) . "<br><br>";
        echo "Orden de las bolas: " . implode(", ", $extraidas) . "<br>";

        echo "<h2>Cartones</h2>";
        foreach ($jugadores as $jugador) {
            echo "<h3>{$jugador['nombre']}</h3>";
            foreach ($jugador["cartones"] as $numCarton => $carton) {
                echo "Cartón " . ($numCarton + 1) . ":";
                mostrarCarton($carton, $extraidas);
                echo "<br>";
            }
        }
    }
    ?>
</body>
</html>
