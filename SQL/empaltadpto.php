<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Añadir Departamento</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">

    Nombre del departamento: 
    <input type="text" name="nombre"><br>

    <input type="submit" value="Añadir">
    <input type="reset" value="Limpiar">
    </form>

    <?php
    // Solo ejecutar si se pulsa submit
    include "funciones.php";
    //include "funcionessql.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {

        $nombre = limpiarCampos($_POST["nombre"]);

        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "empleados";

        try {
            // 1. Conexión
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 2. Iniciar transacción
            $conn->beginTransaction();

            // Departamento más alto en la tabla
            $stmtMax = $conn->query("SELECT MAX(cod_dpto) AS ultimo FROM departamento");
            $fila = $stmtMax->fetch(PDO::FETCH_ASSOC);

            // Si no hay filas
            if (!$fila) {
                $codigo = "D001";
            } else {
                $numero = (int) substr($fila['ultimo'], 1) + 1;
                $codigoSinLetra = "00" . $numero;
                $codigo = "D" . $codigoSinLetra;
            }

            // 3. Preparar y ejecutar
            $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto, nombre_dpto) VALUES (:cod_dpto, :nom_dpto)");

            $stmt->bindParam(':cod_dpto', $codigo);
            $stmt->bindParam(':nom_dpto', $nombre);

            $stmt->execute();
            
            $conn->commit();

            echo "Añadido correctamente.";
        }

        catch(PDOException $e)
            {
            echo "Error: " . $e->getMessage();
            $conn->rollBack();
            }
            
        $conn = null;
    }
    ?>
</body>
</html>