<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor binario (formulario y resultado en el mismo fichero)</title>
</head>
<body>
    <h1>CONVERSOR BINARIO</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    Número Decimal:
    <input type="number" name="num" min="0"><br><br>

    <input type="submit" value="Enviar">
    <input type="reset" value="Borrar">
    </form>

    <?php
    include "funciones.php";

    // Solo se muestra el resultado cuando se ha enviado el formulario
    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $numero = limpiarCampos($_POST["num"]);
        visualizar($numero);
    }
    ?>
</body>
</html>
