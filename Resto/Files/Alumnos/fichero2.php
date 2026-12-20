<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fichero 2 - Alumnos con delimitador ##</title>
</head>
<body>
    <h3>Datos del alumno</h3>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    Nombre:
    <input type="text" name="nombre"><br>

    Apellido 1:
    <input type="text" name="apellido1"><br>

    Apellido 2:
    <input type="text" name="apellido2"><br>

    Fecha de nacimiento:
    <input type="date" name="fecha"><br>

    Localidad:
    <input type="text" name="localidad"><br><br>

    <input type="submit" value="Guardar alumno">
    <input type="reset" value="Borrar">
    </form>

    <?php
    include "funciones2.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $nombre = limpiarCampos($_POST["nombre"]);
        $apellido1 = limpiarCampos($_POST["apellido1"]);
        $apellido2 = limpiarCampos($_POST["apellido2"]);
        $fecha = limpiarCampos($_POST["fecha"]);
        $localidad = limpiarCampos($_POST["localidad"]);

        // Se comprueba que los campos obligatorios tienen valor (el segundo apellido es opcional)
        if ($nombre == "" || $apellido1 == "" || $fecha == "" || $localidad == "") {
            echo "Error: rellena nombre, primer apellido, fecha y localidad.";
        } elseif (str_contains($nombre . $apellido1 . $apellido2 . $localidad, "##")) {
            // ## es el separador del fichero: si lo escribe el usuario se rompería la línea
            echo "Error: no se puede usar ## en los campos.";
        } else {
            guardarAlumno2($nombre, $apellido1, $apellido2, $fecha, $localidad);
        }
    }
    ?>
</body>
</html>
