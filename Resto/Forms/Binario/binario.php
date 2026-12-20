<?php
    include "funciones.php";

    // Se recoge el número enviado por el formulario y se limpia
    $numero = limpiarCampos($_POST["num"]);

    visualizar($numero);
?>
