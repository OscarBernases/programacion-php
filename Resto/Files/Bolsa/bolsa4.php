<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bolsa4.php</title>
</head>
<body>
    <h3>Mostrar un dato de un valor</h3>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    Valor bursátil:
    <select name="valor">
        <?php
        include "funciones2.php";

        $fichero = "ibex35.txt";

        $nombres = obtenerNombres($fichero);
        foreach ($nombres as $nombre) {
            echo "<option value=\"{$nombre}\">{$nombre}</option>";
        }
        ?>
    </select><br><br>

    Dato a mostrar:
    <select name="campo">
        <option value="ultimo">Último</option>
        <option value="varpor">Var. %</option>
        <option value="var">Var.</option>
        <option value="acanio">Ac. % año</option>
        <option value="max">Máximo</option>
        <option value="min">Mínimo</option>
        <option value="vol">Volumen</option>
        <option value="capit">Capitalización</option>
    </select><br><br>

    <input type="submit" value="Visualizar">
    <input type="reset" value="Borrar">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $buscado = limpiarCampos($_POST["valor"]);
        $campo = limpiarCampos($_POST["campo"]);

        $linea = buscarLinea($fichero, $buscado);

        if ($linea === false) {
            echo "No se ha encontrado el valor.";
        } else {
            // obtenerDato devuelve "" si el campo no es uno de los permitidos
            $dato = obtenerDato($linea, $campo);

            if ($dato == "") {
                echo "El dato seleccionado no es válido.";
            } else {
                // Texto que se muestra para cada dato (la clave es el value del desplegable)
                $etiquetas = array("ultimo" => "Último", "varpor" => "Var. %", "var" => "Var.",
                                   "acanio" => "Ac. % año", "max" => "Máximo", "min" => "Mínimo",
                                   "vol" => "Volumen", "capit" => "Capitalización");

                echo "<br>El valor <b>{$etiquetas[$campo]}</b> de {$buscado} es {$dato}";
            }
        }
    }
    ?>
</body>
</html>
