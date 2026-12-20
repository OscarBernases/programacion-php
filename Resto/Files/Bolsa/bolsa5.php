<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bolsa5.php</title>
</head>
<body>
    <h3>Información de todo el IBEX35</h3>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    Mostrar:
    <select name="opcion">
        <option value="totalcapit">Total Capitalización</option>
        <option value="totalvol">Total Volumen</option>
        <option value="mediaultimo">Cotización media</option>
        <option value="suben">Valores que suben</option>
        <option value="bajan">Valores que bajan</option>
        <option value="iguales">Valores sin variación</option>
    </select><br><br>

    <input type="submit" value="Visualizar">
    <input type="reset" value="Borrar">
    </form>

    <?php
    include "funciones2.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $fichero = "ibex35.txt";
        $opcion = limpiarCampos($_POST["opcion"]);

        switch ($opcion) {

            case "totalcapit":
                $total = sumarCampo($fichero, "capit");
                echo "<br><b>Total Capitalización:</b> {$total}";
                break;

            case "totalvol":
                $total = sumarCampo($fichero, "vol");
                echo "<br><b>Total Volumen:</b> {$total}";
                break;

            case "mediaultimo":
                // Media = suma de cotizaciones / número de valores (el -1 es la línea de cabecera)
                $numValores = count(file($fichero)) - 1;
                $media = sumarCampo($fichero, "ultimo") / $numValores;
                echo "<br><b>Cotización media:</b> " . round($media, 2);
                break;

            case "suben":
                echo "<br><b>Valores que suben:</b> " . contarVariaciones($fichero, "suben");
                break;

            case "bajan":
                echo "<br><b>Valores que bajan:</b> " . contarVariaciones($fichero, "bajan");
                break;

            case "iguales":
                echo "<br><b>Valores sin variación:</b> " . contarVariaciones($fichero, "iguales");
                break;

            default:
                echo "La opción seleccionada no es válida.";
        }
    }
    ?>
</body>
</html>
