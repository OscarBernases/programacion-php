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
    Codigo: 
    <input type="text" name="cod_dept"><br>

    Nombre: 
    <input type="text" name="nombre"><br>

    <input type="submit" value="Añadir">
    <input type="reset" value="Limpiar">
    </form>

    <?php
    // Solo ejecutar si se pulsa submit
    include "funciones.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {

        $codigo = limpiarCampos($_POST["cod_dept"]);
        $nombre = limpiarCampos($_POST["nombre"]);

        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "empresa";
        try {
            // 1. Conexión
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 2. prepare sql and bind parameters
            $conn->beginTransaction();

            $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto,nom_dpto) VALUES (:cod_dpto,:nom_dpto)");
            $stmt->bindParam(':cod_dpto', $cod_dpto);
            $stmt->bindParam(':nom_dpto', $nom_dpto);
        
            // insert a row
            $cod_dpto = $codigo;
            $nom_dpto = $nombre;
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