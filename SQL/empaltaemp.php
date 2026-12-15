<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta Empleado</title>
</head>
<body>
    <?php
    include "funciones.php";

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empleados";

    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmtDpto = $conn->prepare("SELECT cod_dpto, nombre_dpto FROM departamento");
    $stmtDpto->execute();
    $departamentos = $stmtDpto->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h1>Alta de Empleado</h1>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        DNI:
        <input type="text" name="dni" required><br>

        Nombre:
        <input type="text" name="nombre" required><br>

        Apellidos:
        <input type="text" name="apellidos" required><br>

        Fecha nac.:
        <input type="date" name="fecha_nac" required><br>

        Salario:
        <input type="number" step="0.01" name="salario" required><br>

        Departamento:
        <select name="cod_dpto" required>
            <?php  
                foreach ($departamentos as $departamento) {
                    echo "<option value='" . $departamento["cod_dpto"] . "'>";
                    echo $departamento["nombre_dpto"];
                    echo "</option>";
                }
            ?>
        </select><br>

        <input type="submit" value="Dar de alta">
    </form>

    <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $dni = limpiarCampos($_POST["dni"]);
            $nombre = limpiarCampos($_POST["nombre"]);
            $apellidos = limpiarCampos($_POST["apellidos"]);
            $fechaNac = limpiarCampos($_POST["fecha_nac"]);
            $salario = limpiarCampos($_POST["salario"]);
            $cod_dpto = limpiarCampos($_POST["cod_dpto"]);
            $fechaIni = date("Y-m-d"); // Fecha Actual

            try {
                $conn->beginTransaction();

                $stmt1 = $conn->prepare("INSERT INTO empleado (dni, nombre, apellidos, fecha_nac, salario) VALUES (:dni, :nombre, :apellidos, :fecha_nac, :salario)");
                $stmt1->bindParam(':dni', $dni);
                $stmt1->bindParam(':nombre', $nombre);
                $stmt1->bindParam(':apellidos', $apellidos);
                $stmt1->bindParam(':fecha_nac', $fechaNac);
                $stmt1->bindParam(':salario', $salario);
                $stmt1->execute();

                $stmt2 = $conn->prepare("INSERT INTO emple_depart (dni, cod_dpto, fecha_ini, fecha_fin) VALUES (:dni, :cod_dpto, :fecha_ini, NULL)");
                $stmt2->bindParam(':dni', $dni);
                $stmt2->bindParam(':cod_dpto', $cod_dpto);
                $stmt2->bindParam(':fecha_ini', $fechaIni);
                $stmt2->execute();

                $conn->commit();
                echo "Empleado dado de alta correctamente.";
            } catch (PDOException $e) {
                $conn->rollBack();
                echo "Error: " . $e->getMessage();
            }
            $conn = null;
        }
    ?>
</body>
</html>