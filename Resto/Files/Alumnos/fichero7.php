<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fichero 7 - Operaciones con ficheros</title>
</head>
<body>
    <h3>Operaciones Sistema Ficheros</h3>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    Fichero origen (ruta/nombre):
    <input type="text" name="origen" size="40"><br>

    Fichero destino (ruta/nombre):
    <input type="text" name="destino" size="40"><br><br>

    <input type="radio" name="operacion" value="copiar" checked> Copiar fichero<br>
    <input type="radio" name="operacion" value="renombrar"> Renombrar fichero<br>
    <input type="radio" name="operacion" value="borrar"> Borrar fichero<br><br>

    <input type="submit" value="Ejecutar operación">
    <input type="reset" value="Borrar">
    </form>

    <?php
    include "funciones2.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $origen = limpiarCampos($_POST["origen"]);
        $destino = limpiarCampos($_POST["destino"]);
        $operacion = limpiarCampos($_POST["operacion"]);

        echo "<h3>Resultado:</h3>";
        operarFichero($origen, $destino, $operacion);
    }
    ?>
</body>
</html>
