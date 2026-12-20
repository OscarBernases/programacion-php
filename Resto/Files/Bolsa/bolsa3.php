<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bolsa3.php</title>
</head>
<body>
    <h3>Cotización, máximo y mínimo de un valor</h3>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    Valor bursátil:
    <select name="valor">
        <?php
        include "funciones2.php";

        $fichero = "ibex35.txt";

        // El desplegable se rellena con los nombres que hay en el fichero
        $nombres = obtenerNombres($fichero);
        foreach ($nombres as $nombre) {
            echo "<option value=\"{$nombre}\">{$nombre}</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" value="Visualizar">
    <input type="reset" value="Borrar">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $buscado = limpiarCampos($_POST["valor"]);
        $linea = buscarLinea($fichero, $buscado);

        if ($linea === false) {
            echo "No se ha encontrado el valor.";
        } else {
            // convertirNumero pasa "74,46" a 74.46 para mostrarlo como en el ejemplo
            $ultimo = convertirNumero(obtenerDato($linea, "ultimo"));
            $max = convertirNumero(obtenerDato($linea, "max"));
            $min = convertirNumero(obtenerDato($linea, "min"));

            echo "<br>El valor Cotización de {$buscado} es {$ultimo}<br>";
            echo "Cotización Máxima de {$buscado} es {$max}<br>";
            echo "Cotización Mínima de {$buscado} es {$min}<br>";
        }
    }
    ?>
</body>
</html>
