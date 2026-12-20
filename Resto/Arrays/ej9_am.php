<HTML>
<HEAD><TITLE> EJ9 Arrays Multidimensionales - Productos</TITLE></HEAD>
<BODY>
<?php
    // Cada producto es un array asociativo dentro de un array (como una tabla de base de datos)
    $productos = array(
        array("id" => 1, "nombre" => "Monitor", "precio" => 189.99, "stock" => 10),
        array("id" => 2, "nombre" => "Teclado", "precio" => 49.95, "stock" => 0),
        array("id" => 3, "nombre" => "Ratón", "precio" => 25.99, "stock" => 35),
        array("id" => 4, "nombre" => "Disco SSD", "precio" => 79.95, "stock" => 12),
        array("id" => 5, "nombre" => "Memoria RAM", "precio" => 54.00, "stock" => 0),
        array("id" => 6, "nombre" => "Webcam", "precio" => 39.90, "stock" => 7)
    );

    // a) Mostrar todos los productos
    echo "<h3>a) Todos los productos</h3>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th></tr>";
    foreach ($productos as $producto) {
        echo "<tr>";
        echo "<td>{$producto['id']}</td>";
        echo "<td>{$producto['nombre']}</td>";
        echo "<td>{$producto['precio']} €</td>";
        echo "<td>{$producto['stock']}</td>";
        echo "</tr>";
    }
    echo "</table>";

    // b) Solo los productos con stock
    echo "<h3>b) Productos con stock</h3>";
    foreach ($productos as $producto) {
        if ($producto['stock'] > 0) {
            echo "{$producto['nombre']} ({$producto['stock']} unidades)<br>";
        }
    }

    // c) Valor del stock de cada producto (precio x stock) y d) valor total del inventario
    echo "<h3>c) Valor del stock de cada producto</h3>";
    $totalInventario = 0;
    foreach ($productos as $producto) {
        $valor = $producto['precio'] * $producto['stock'];
        $totalInventario = $totalInventario + $valor;
        echo "{$producto['nombre']}: " . number_format($valor, 2) . " €<br>";
    }

    echo "<h3>d) Valor total del inventario</h3>";
    echo number_format($totalInventario, 2) . " €";

    // e) Producto más caro y f) producto con mayor stock
    $masCaro = $productos[0];
    $mayorStock = $productos[0];
    foreach ($productos as $producto) {
        if ($producto['precio'] > $masCaro['precio']) {
            $masCaro = $producto;
        }
        if ($producto['stock'] > $mayorStock['stock']) {
            $mayorStock = $producto;
        }
    }

    echo "<h3>e) Producto más caro</h3>";
    echo "{$masCaro['nombre']} ({$masCaro['precio']} €)";

    echo "<h3>f) Producto con mayor stock</h3>";
    echo "{$mayorStock['nombre']} ({$mayorStock['stock']} unidades)";

    // g) Nuevo array solo con los productos disponibles (stock > 0)
    $disponibles = array();
    foreach ($productos as $producto) {
        if ($producto['stock'] > 0) {
            $disponibles[] = $producto;
        }
    }
    echo "<h3>g) Productos disponibles</h3>";
    echo "Hay " . count($disponibles) . " productos disponibles:<br>";
    foreach ($disponibles as $producto) {
        echo "{$producto['nombre']}<br>";
    }

    // h) Ordenar por precio de menor a mayor:
    // se saca una columna con los precios y array_multisort ordena con ella todo el array
    $precios = array_column($productos, "precio");
    $porPrecio = $productos;
    array_multisort($precios, SORT_ASC, $porPrecio);

    echo "<h3>h) Productos ordenados por precio</h3>";
    foreach ($porPrecio as $producto) {
        echo "{$producto['nombre']}: {$producto['precio']} €<br>";
    }
?>
</BODY>
</HTML>
