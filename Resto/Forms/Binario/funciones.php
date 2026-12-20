<?php

function limpiarCampos($campo) {
  $campo = trim($campo);
  $campo = stripslashes($campo);
  $campo = htmlspecialchars($campo);
  return $campo;
}

// Convierte un número decimal a binario con la función de PHP decbin
function obtenerBinario($num) {
    $binario = decbin($num);
    return $binario;
}

function visualizar($num) {

    echo "<h1>CONVERSOR BINARIO</h1>";

    // ctype_digit comprueba que solo hay cifras (no vacío, no negativo, no decimal, no letras)
    if (ctype_digit($num)) {
        $binario = obtenerBinario($num);
        echo "Número Decimal: {$num}<br>";
        echo "Número Binario: {$binario}";
    } else {
        echo "Error: introduce un número entero mayor o igual que 0";
    }
}

?>
