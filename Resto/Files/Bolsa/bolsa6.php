<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bolsa6.php</title>
</head>
<body>
    <h3>Valores más destacados del IBEX35</h3>
    <?php
    include "funciones2.php";

    $fichero = "ibex35.txt";

    if (!file_exists($fichero)) {
        echo "Error: el fichero {$fichero} no existe.";
    } else {
        // buscarExtremo devuelve el nombre del valor y su dato entre paréntesis
        echo "<table border='1'>";
        echo "<tr><th colspan='2'>Resultados</th></tr>";
        echo "<tr><td>Máxima cotización:</td><td>" . buscarExtremo($fichero, "ultimo", "max") . "</td></tr>";
        echo "<tr><td>Mínima cotización:</td><td>" . buscarExtremo($fichero, "ultimo", "min") . "</td></tr>";
        echo "<tr><td>Mayor volumen:</td><td>" . buscarExtremo($fichero, "vol", "max") . "</td></tr>";
        echo "<tr><td>Menor volumen:</td><td>" . buscarExtremo($fichero, "vol", "min") . "</td></tr>";
        echo "<tr><td>Máxima capitalización:</td><td>" . buscarExtremo($fichero, "capit", "max") . "</td></tr>";
        echo "<tr><td>Mínima capitalización:</td><td>" . buscarExtremo($fichero, "capit", "min") . "</td></tr>";
        echo "</table>";
    }
    ?>
</body>
</html>
