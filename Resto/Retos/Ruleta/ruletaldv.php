<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruleta LDV - Apuestas</title>
</head>
<body>
    <h1>Ruleta LDV</h1>

    <?php
    include "ruletafun.php";

    $jugadores = leerJugadores();

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        // ---------- JUGADA: se gira la ruleta y se calculan los premios ----------
        $numero = rand(0, 36);
        $color = colorNumero($numero);

        echo "<h3>Ha salido el {$numero} ({$color})</h3>";
        echo "<table border='1'>";
        echo "<tr><th>Jugador</th><th>Apuestas</th><th>Premio</th><th>Saldo anterior</th><th>Saldo final</th></tr>";

        // $i es la posición del jugador en el array; se usa también en los nombres del formulario
        foreach ($jugadores as $i => $jugador) {

            if (!puedeJugar($jugador)) {
                continue;
            }

            // Apuestas del jugador (si no marcó nada, el array queda vacío o el texto vacío)
            $numeros = $_POST["numeros"][$i] ?? array();
            $paridad = $_POST["paridad"][$i] ?? "";
            $mitad = $_POST["mitad"][$i] ?? "";
            $colorApostado = $_POST["color"][$i] ?? "";

            // Se cuentan las apuestas: cada número marcado y cada opción exterior elegida
            $apuestas = 0;
            $premio = 0;

            // Apuesta a números: acierta si coincide con el que ha salido (paga 36 veces)
            $numeros = array_unique($numeros);
            foreach ($numeros as $n) {
                if ($n >= 0 && $n <= 36) {
                    $apuestas++;
                    if ($n == $numero) {
                        $premio = $premio + 36;
                    }
                }
            }

            // Apuestas exteriores: pagan el doble si aciertan. Si sale el 0 se pierden todas.
            if ($paridad == "par" || $paridad == "impar") {
                $apuestas++;
                if (($paridad == "par" && $numero != 0 && $numero % 2 == 0) || ($paridad == "impar" && $numero % 2 == 1)) {
                    $premio = $premio + 2;
                }
            }
            if ($mitad == "falta" || $mitad == "pasa") {
                $apuestas++;
                if (($mitad == "falta" && $numero >= 1 && $numero <= 18) || ($mitad == "pasa" && $numero >= 19)) {
                    $premio = $premio + 2;
                }
            }
            if ($colorApostado == "rojo" || $colorApostado == "negro") {
                $apuestas++;
                if ($colorApostado == $color) {
                    $premio = $premio + 2;
                }
            }

            // Cada apuesta cuesta 1 €. Si no tiene saldo para todas, no juega esta ronda
            if ($apuestas > $jugador[6]) {
                echo "<tr><td>{$jugador[5]}</td><td colspan='4'>Saldo insuficiente para {$apuestas} apuestas</td></tr>";
                continue;
            }

            $saldoAnterior = $jugador[6];
            $saldoFinal = $saldoAnterior - $apuestas + $premio;
            $jugadores[$i][6] = $saldoFinal;   // se actualiza el saldo en el array

            echo "<tr>";
            echo "<td>{$jugador[5]}</td>";
            echo "<td>{$apuestas}</td>";
            echo "<td>{$premio} €</td>";
            echo "<td>{$saldoAnterior} €</td>";
            echo "<td>{$saldoFinal} €</td>";
            echo "</tr>";
        }
        echo "</table>";

        // Los nuevos saldos se guardan en el fichero
        guardarJugadores($jugadores);

        // OJO: si se recarga esta página (F5) se repite la jugada y se vuelven a cobrar las apuestas.
        echo "<p><a href=\"ruletaldv.php\">Nueva jugada</a></p>";

    } else {
        // ---------- FORMULARIO DE APUESTAS ----------
        echo "<p>Cada apuesta cuesta 1 €. Número exacto paga x36; par/impar, falta/pasa y rojo/negro pagan x2.</p>";

        echo "<form action=\"" . htmlspecialchars($_SERVER["PHP_SELF"]) . "\" method=\"post\">";

        $hayJugadores = false;

        foreach ($jugadores as $i => $jugador) {

            if (!puedeJugar($jugador)) {
                echo "<p>{$jugador[5]} no puede jugar (menor de edad o saldo de 10 € o menos).</p>";
                continue;
            }
            $hayJugadores = true;

            echo "<fieldset>";
            echo "<legend>{$jugador[5]} (saldo: {$jugador[6]} €)</legend>";

            // 1. Números del 0 al 36 (checkbox: se pueden marcar varios)
            echo "<b>Apuesta a números</b><br>";
            for ($n = 0; $n <= 36; $n++) {
                echo "<label><input type=\"checkbox\" name=\"numeros[{$i}][]\" value=\"{$n}\"> {$n}</label> ";
            }

            // 2. Apuestas exteriores (radio: una opción de cada grupo)
            echo "<br><br><b>Apuestas exteriores</b><br>";
            echo "Par/Impar:
                  <input type=\"radio\" name=\"paridad[{$i}]\" value=\"\" checked> Ninguna
                  <input type=\"radio\" name=\"paridad[{$i}]\" value=\"par\"> Par
                  <input type=\"radio\" name=\"paridad[{$i}]\" value=\"impar\"> Impar<br>";
            echo "Falta/Pasa:
                  <input type=\"radio\" name=\"mitad[{$i}]\" value=\"\" checked> Ninguna
                  <input type=\"radio\" name=\"mitad[{$i}]\" value=\"falta\"> Falta (1-18)
                  <input type=\"radio\" name=\"mitad[{$i}]\" value=\"pasa\"> Pasa (19-36)<br>";
            echo "Rojo/Negro:
                  <input type=\"radio\" name=\"color[{$i}]\" value=\"\" checked> Ninguna
                  <input type=\"radio\" name=\"color[{$i}]\" value=\"rojo\"> Rojo
                  <input type=\"radio\" name=\"color[{$i}]\" value=\"negro\"> Negro<br>";

            echo "</fieldset><br>";
        }

        if ($hayJugadores) {
            echo "<input type=\"submit\" value=\"Enviar apuestas\">";
            echo "<input type=\"reset\" value=\"Limpiar selección\">";
        } else {
            echo "No hay jugadores que puedan jugar.";
        }

        echo "</form>";
        echo "<p><a href=\"ruletareg.php\">Registrar jugadores</a></p>";
    }
    ?>
</body>
</html>
