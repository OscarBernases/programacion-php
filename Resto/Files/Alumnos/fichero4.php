<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fichero 4 - Mostrar alumnos2.txt</title>
</head>
<body>
    <h3>Mostrar datos alumnos</h3>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    <input type="submit" value="Mostrar datos del fichero alumnos2.txt">
    </form>

    <?php
    include "funciones2.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        // Primero se comprueba que el fichero existe (así no da error al abrirlo)
        if (!file_exists("alumnos2.txt")) {
            echo "Error: el fichero alumnos2.txt no existe.";
        } else {
            $fichero = fopen("alumnos2.txt", "r");
            $contador = 0;

            echo "<table border='1'>";
            echo "<tr><th>Nombre</th><th>Apellido 1</th><th>Apellido 2</th><th>Fecha nacimiento</th><th>Localidad</th></tr>";

            // fgets lee una línea cada vez hasta que se acaba el fichero
            while (($linea = fgets($fichero)) !== false) {
                mostrarAlumno2($linea);
                $contador++;
            }

            echo "</table>";
            echo "Existen {$contador} lineas en el fichero.";

            fclose($fichero);
        }
    }
    ?>
</body>
</html>
