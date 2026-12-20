<HTML>
<HEAD><TITLE> EJ3 - Arrays Asociativos (productos)</TITLE></HEAD>
<BODY>
<?php
    // Array asociativo: clave = código del producto, valor = precio
    $productos = array(
        "MON01" => 189.99,
        "TEC02" => 45.50,
        "RAT03" => 25.99,
        "SSD04" => 79.95,
        "RAM05" => 54.00
    );

    // a) Mostrar todos los productos
    echo "<h3>a) Productos y precios</h3>";
    foreach ($productos as $codigo => $precio) {
        echo "{$codigo}: {$precio} €<br>";
    }

    // b) Más caro y más barato (max/min devuelven el precio, array_search busca su código)
    $precioMax = max($productos);
    $precioMin = min($productos);
    $codigoMax = array_search($precioMax, $productos);
    $codigoMin = array_search($precioMin, $productos);

    echo "<h3>b) Más caro y más barato</h3>";
    echo "Más caro: {$codigoMax} ({$precioMax} €)<br>";
    echo "Más barato: {$codigoMin} ({$precioMin} €)<br>";

    // c) Precio medio = suma de precios / número de productos
    $media = array_sum($productos) / count($productos);
    echo "<h3>c) Precio medio</h3>";
    echo number_format($media, 2) . " €<br>";

    // d) Productos que superan la media
    echo "<h3>d) Productos por encima de la media</h3>";
    foreach ($productos as $codigo => $precio) {
        if ($precio > $media) {
            echo "{$codigo}: {$precio} €<br>";
        }
    }

    // e) Ordenar por precio ascendente (asort mantiene la clave de cada precio)
    echo "<h3>e) Ordenados por precio</h3>";
    $porPrecio = $productos;
    asort($porPrecio);
    foreach ($porPrecio as $codigo => $precio) {
        echo "{$codigo}: {$precio} €<br>";
    }

    // f) Ordenar por código (ksort ordena por la clave)
    echo "<h3>f) Ordenados por código</h3>";
    $porCodigo = $productos;
    ksort($porCodigo);
    foreach ($porCodigo as $codigo => $precio) {
        echo "{$codigo}: {$precio} €<br>";
    }

    // g) Comprobar si existe un código (se prueba uno que existe y otro que no)
    echo "<h3>g) Comprobar código</h3>";
    $codigoBuscado = "SSD04";
    if (array_key_exists($codigoBuscado, $productos)) {
        echo "El código {$codigoBuscado} existe y cuesta {$productos[$codigoBuscado]} €<br>";
    } else {
        echo "El código {$codigoBuscado} NO existe<br>";
    }

    $codigoBuscado = "CPU99";
    if (array_key_exists($codigoBuscado, $productos)) {
        echo "El código {$codigoBuscado} existe y cuesta {$productos[$codigoBuscado]} €<br>";
    } else {
        echo "El código {$codigoBuscado} NO existe<br>";
    }
?>
</BODY>
</HTML>
