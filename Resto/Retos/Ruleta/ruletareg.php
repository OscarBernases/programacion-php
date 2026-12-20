<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruleta LDV - Registro de jugadores</title>
</head>
<body>
    <h1>Ruleta LDV</h1>
    <h3>Registro de jugadores</h3>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    DNI:
    <input type="text" name="dni" placeholder="12345678Z" maxlength="9"><br>

    Nombre:
    <input type="text" name="nombre"><br>

    Primer apellido:
    <input type="text" name="apellido1"><br>

    Segundo apellido:
    <input type="text" name="apellido2"><br>

    Fecha de nacimiento:
    <input type="date" name="fecha"><br>

    Alias:
    <input type="text" name="alias"><br>

    Saldo inicial (€):
    <input type="number" name="saldo" value="250" step="0.01"><br><br>

    <input type="submit" value="Registrar jugador">
    <input type="reset" value="Limpiar formulario">
    </form>

    <p><a href="ruletaldv.php">Ir a apuestas</a></p>

    <?php
    include "ruletafun.php";

    $jugadores = leerJugadores();

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $dni = strtoupper(limpiarCampos($_POST["dni"]));
        $nombre = limpiarCampos($_POST["nombre"]);
        $apellido1 = limpiarCampos($_POST["apellido1"]);
        $apellido2 = limpiarCampos($_POST["apellido2"]);
        $fecha = limpiarCampos($_POST["fecha"]);
        $alias = limpiarCampos($_POST["alias"]);
        $saldo = limpiarCampos($_POST["saldo"]);

        // Se van guardando los errores en un array; si al final está vacío, todo es correcto
        $errores = array();

        if (count($jugadores) >= 4) {
            $errores[] = "Ya hay 4 jugadores registrados (máximo permitido).";
        }
        if (!dniValido($dni)) {
            $errores[] = "El DNI no es válido (8 números y la letra correcta).";
        }
        if ($nombre == "" || $apellido1 == "" || $apellido2 == "" || $alias == "") {
            $errores[] = "Nombre, apellidos y alias son obligatorios.";
        }
        if (str_contains($nombre . $apellido1 . $apellido2 . $alias, "#")) {
            // # es el separador del fichero
            $errores[] = "No se puede usar el carácter # en los campos.";
        }
        if ($fecha == "") {
            $errores[] = "La fecha de nacimiento es obligatoria.";
        } elseif (calcularEdad($fecha) < 18) {
            $errores[] = "Los menores de edad no pueden jugar.";
        }
        if (!is_numeric($saldo) || $saldo <= 10) {
            $errores[] = "El saldo inicial debe ser un número superior a 10 €.";
        }

        // Comprobar que no existe ya un jugador con ese DNI o ese alias
        foreach ($jugadores as $jugador) {
            if ($jugador[0] == $dni) {
                $errores[] = "Ya existe un jugador con ese DNI.";
            }
            if (strtolower($jugador[5]) == strtolower($alias)) {
                $errores[] = "Ya existe un jugador con ese alias.";
            }
        }

        if (count($errores) > 0) {
            foreach ($errores as $error) {
                echo "{$error}<br>";
            }
        } else {
            // Se añade el nuevo jugador al array y se guarda todo en el fichero
            $jugadores[] = array($dni, $nombre, $apellido1, $apellido2, $fecha, $alias, $saldo);
            guardarJugadores($jugadores);

            echo "Jugador registrado correctamente.";
        }
    }

    // Lista de jugadores registrados
    echo "<h3>Jugadores registrados (" . count($jugadores) . "/4)</h3>";
    foreach ($jugadores as $jugador) {
        echo "{$jugador[5]} - saldo: {$jugador[6]} €<br>";
    }
    ?>
</body>
</html>
