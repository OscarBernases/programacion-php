# Resumen PHP para el examen

## 1. Salida, variables y comentarios

```php
<?php
    $nombre = "Ana";
    $edad = 20;
    echo "Hola " . $nombre;
?>
```

- `echo` muestra texto en la página.
- El punto `.` une textos.
- Las variables empiezan por `$`.
- `//` comenta una línea. `/* */` comenta varias.

`sprintf` monta un texto con un formato y lo devuelve. No lo muestra. Podría guardarlo en una variable.

`printf` hace lo mismo y además lo muestra.

| Marca | Qué mete |
|---|---|
| `%s` | un texto |
| `%d` | un número entero |
| `%.2f` | un decimal con 2 cifras |
| `%03d` | un entero rellenado con ceros hasta 3 cifras. `sprintf("D%03d", 1)` da `"D001"` |
| `%b` | pasa el número a binario |
| `%08b` | binario de 8 cifras, rellenado con ceros. `sprintf("%08b", 1)` da `"00000001"` |

```php
echo sprintf("Hola %s", $nombre);
printf("Premio: %.2f", 25);
```
Cada marca es un hueco. El valor se mete en ese hueco, en el mismo orden.

`%s` mete un texto:

```php
sprintf("Jugador: %s", "Mario");
// "Jugador: Mario"
```

`%d` mete un entero:

```php
sprintf("Edad: %d", 24);
// "Edad: 24"
```

`%.2f` mete un decimal con 2 cifras:

```php
printf("Premio: %.2f", 25);
// Premio: 25.00

printf("Premio: %.2f", 12.5);
// Premio: 12.50
```

`%03d` rellena el entero con ceros hasta 3 cifras:

```php
sprintf("%03d", 1);   // "001"
sprintf("%03d", 24);  // "024"
sprintf("D%03d", 1);  // "D001"
```

`%b` pasa el número a binario:

```php
sprintf("%b", 5); // "101"
sprintf("%b", 8); // "1000"
```

`%08b` deja el binario en 8 cifras, rellenando con ceros:

```php
sprintf("%08b", 5); // "00000101"
sprintf("%08b", 8); // "00001000"
```

Con varios huecos, los valores van en el mismo orden que las marcas:

```php
printf("%s recibe %.2f", "Ana", 25);
// Ana recibe 25.00
```

`sprintf` devuelve el texto y se puede guardar. `printf` lo muestra directamente.

```php
$texto = sprintf("Hola %s", $nombre);
echo $texto;
printf("Hola %s", $nombre);
```

## 2. Condiciones y bucles

```php
if ($bote <= 0) {
    echo "El bote no vale";
} elseif ($bote < 10) {
    echo "Bote pequeño";
} else {
    echo "Bote correcto";
}

switch ($opcion) {
    case 1:
        echo "Alta";
        break;
    case 2:
        echo "Listado";
        break;
    default:
        echo "Opción no válida";
}

for ($i = 0; $i < 3; $i++) {
    echo $i;
}

foreach ($nombres as $nombre) {
    echo $nombre;
}

foreach ($jugador as $clave => $valor) {
    echo $clave . ": " . $valor;
}
```

- `==` compara valores. `!=` es distinto. `&&` es y. `||` es o.
- `break` sale del `switch` o del bucle.
- En `foreach ($array as $clave => $valor)`, `$clave` es la posición y `$valor` es lo guardado.

## 3. Funciones e include

```php
function sumar($a, $b) {
    return $a + $b;
}

$resultado = sumar(2, 3);

include "funciones.php";
```

- `function` declara la función.
- `return` devuelve un valor y termina la función.
- `include` carga otro archivo. Si falla, avisa y sigue. `require` falla y para el programa.

## 4. Formulario

```html
<form action="main.php" method="post">
    <label>Jugador 1:</label>
    <input type="text" name="jugador1"><br><br>

    <input type="submit" name="enviar" value="Jugar">
</form>
```

Si el formulario y el PHP están en el mismo archivo `.php`, el formulario se envía a sí mismo:

```php
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
```

```php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar"])) {
    $nombre = test_input($_POST["jugador1"]);
}
```

- `method="post"` envía los datos sin ponerlos en la URL.
- `name` es la clave con la que PHP los lee en `$_POST["name"]`.
- `isset($_POST["enviar"])` comprueba que se pulsó el botón.
- `empty($nombre)` es verdadero si el dato está vacío.

```php
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
```

## 5. Texto

| Función | Sintaxis | Qué hace |
|---|---|---|
| `trim` | `trim($texto)` | Quita espacios de los extremos |
| `stripslashes` | `stripslashes($texto)` | Quita las barras `\` |
| `htmlspecialchars` | `htmlspecialchars($texto)` | Convierte `<` y `>` para mostrarlos como texto |
| `strlen` | `strlen($texto)` | Cuenta las letras |
| `substr` | `substr($texto, 0, 2)` | Coge un trozo. Empieza en la posición 0 y coge 2 letras |
| `strtoupper` | `strtoupper($texto)` | Pasa a mayúsculas |
| `strtolower` | `strtolower($texto)` | Pasa a minúsculas |
| `explode` | `explode(" ", $texto)` | Parte el texto y devuelve un array |
| `implode` | `implode(" ", $cartas)` | Une un array en un texto |
| `str_pad` | `str_pad($n, 3, "0", STR_PAD_LEFT)` | Rellena hasta una longitud. `"1"` queda `"001"` |
| `strpos` | `strpos($texto, "a")` | Posición de un trozo. Si no está, devuelve `false` |
| `ucwords` | `ucwords($texto)` | Pone en mayúscula la primera letra de cada palabra. `ucwords("ana lopez")` da `"Ana Lopez"` |
| `ucfirst` | `ucfirst($texto)` | Pone en mayúscula solo la primera letra del texto. `ucfirst("ana lopez")` da `"Ana lopez"` |
| `str_ends_with` | `str_ends_with($texto, $final)` | Verdadero si el texto termina por ese trozo. `str_ends_with("resultado.txt", ".txt")` |
| `str_starts_with` | `str_starts_with($texto, $inicio)` | Verdadero si el texto empieza por ese trozo |
| `str_contains` | `str_contains($texto, $trozo)` | Verdadero si el trozo aparece dentro del texto |
| `str_replace` | `str_replace(" ", "-", $texto)` | Cambia un trozo por otro. Aquí cada espacio pasa a ser un guion |

```php
substr("Ana", 0, 1);          // "A"
substr("D001", 1);            // "001"
explode(" ", "Ana Lopez");    // ["Ana", "Lopez"]
implode(" ", [6, 6, 2]);      // "6 6 2"
```

## 6. Números

| Función | Sintaxis | Qué hace |
|---|---|---|
| `(int)` | `(int) $dato` | Convierte a entero |
| `(float)` | `(float) $dato` | Convierte a decimal |
| `intval` | `intval($dato)` | Igual que `(int)` |
| `round` | `round($numero, 2)` | Redondea a 2 decimales |
| `max` | `max($cartas)` | El valor más alto del array |
| `min` | `min($cartas)` | El valor más bajo del array |
| `count` | `count($array)` | Cuántos elementos tiene |
| `rand` | `rand(1, 60)` | Entero al azar entre 1 y 60 |
| `number_format` | `number_format($numero, 2, ",", ".")` | Muestra el número con 2 decimales. El tercer dato es el separador decimal y el cuarto el de miles |

```php
$bote = (float) test_input($_POST["bote"]);
$premio = round($total / $num_ganadores, 2);
```

## 7. Arrays

```php
$cartas = [1, 2, 3, 4, 5, 6];
$cartas[] = 7;                 // añade al final
$jugador = [
    "nombre" => "Ana",
    "premio" => 0
];
echo $jugador["nombre"];
```

| Función | Sintaxis | Qué hace |
|---|---|---|
| `count` | `count($array)` | Número de elementos |
| `shuffle` | `shuffle($array)` | Mezcla el array. Lo cambia ahí mismo |
| `array_shift` | `array_shift($array)` | Saca el primer valor y lo quita |
| `array_pop` | `array_pop($array)` | Saca el último valor y lo quita |
| `array_slice` | `array_slice($array, 0, 3)` | Coge 3 elementos desde la posición 0 |
| `array_values` | `array_values($array)` | Reordena las posiciones a 0, 1, 2 |
| `array_count_values` | `array_count_values($cartas)` | Cuenta cuántas veces sale cada valor |
| `in_array` | `in_array($valor, $array)` | Verdadero si el valor está dentro |
| `array_search` | `array_search($valor, $array)` | Devuelve la posición de ese valor |
| `array_keys` | `array_keys($array)` | Devuelve solo las posiciones |
| `array_merge` | `array_merge($a, $b)` | Une dos arrays |
| `range` | `range(1, 60)` | Crea `[1, 2, 3, ... 60]` |
| `asort` | `asort($alumnos)` | Ordena por el valor, de menor a mayor, y conserva la clave |
| `arsort` | `arsort($alumnos)` | Igual, pero de mayor a menor |
| `ksort` | `ksort($alumnos)` | Ordena por la clave |

## Tabla con for

```php
$num = 8;
echo "<table border='1'>";
echo "<tr><th>Operación</th><th>Resultado</th></tr>";

for ($i = 1; $i <= 10; $i++) {
    $resultado = $num * $i;
    echo "<tr>";
    echo "<td>$num x $i</td>";
    echo "<td>$resultado</td>";
    echo "</tr>";
}

echo "</table>";
```
```php
$conteo = array_count_values([6, 6, 2]);
// [6 => 2, 2 => 1]

foreach ($conteo as $valor => $veces) {
    echo $valor . " sale " . $veces . " veces";
}

$carta = array_shift($baraja); // saca la primera y la quita
```

## 8. Ficheros

| Modo | Qué hace |
|---|---|
| `"r"` | Solo leer. El fichero tiene que existir |
| `"w"` | Escribir. Si no existe, lo crea. Si existe, lo vacía |
| `"a"` | Añadir al final. Si no existe, lo crea |

```php
$archivo = fopen("resultado.txt", "w");
fwrite($archivo, "AL#Pareja#0\n");
fclose($archivo);

$archivo = fopen("datos.txt", "a");
fwrite($archivo, $linea . "\n");
fclose($archivo);

$texto = file_get_contents("datos.txt");
file_put_contents("datos.txt", $linea . "\n", FILE_APPEND);
```

- `fopen` abre el fichero y devuelve el manejador.
- `fwrite` escribe.
- `fclose` lo cierra.
- `FILE_APPEND` añade sin borrar lo que ya había.
- `file_exists` por ejemplo `file_exists("alumnos1.txt")`  Verdadero si el fichero existe. Se mira antes de leerlo 

Línea de ancho fijo. Cada dato se rellena con espacios hasta su longitud y luego se juntan:

Línea de ancho fijo. Cada dato se rellena hasta su longitud y luego se juntan:

```php
// Alarga el nombre hasta 40 caracteres. Rellena con espacios a la derecha
$nombre = str_pad($nombre, 40, " "); // 40

// Igual, hasta 41. Si no se pone el relleno, usa espacios a la derecha
$apellido1 = str_pad($apellido1, 41); // 81

// Pega los dos textos, ya con su ancho fijo
$linea = $nombre . $apellido1;

// "a" abre el fichero para añadir al final. Si no existe, lo crea
$archivo = fopen("alumnos1.txt", "a");

// Escribe la línea. \n hace que el siguiente alumno empiece en otra fila
fwrite($archivo, $linea . "\n");

// Cierra el fichero
fclose($archivo);
```

Lectura línea a línea, como en clase:

```php
// Cada línea del fichero pasa a ser una posición del array
$lineas = file("alumnos1.txt");

// Una vuelta por cada línea
foreach ($lineas as $linea) {
    // substr(texto, desde, cuantos). trim quita los espacios del relleno
    $nombre    = trim(substr($linea, 0, 40));  // caracteres 1 a 40
    $apellido1 = trim(substr($linea, 40, 41)); // caracteres 41 a 81
    $apellido2 = trim(substr($linea, 81, 42)); // caracteres 82 a 123
    $fecha     = trim(substr($linea, 123, 10)); // caracteres 124 a 133
    $localidad = trim(substr($linea, 133, 27)); // caracteres 134 a 160
}
```

Datos de un fichero:

```php
basename($ruta);                                 // solo el nombre
realpath($ruta);                                 // ruta completa
filesize($ruta);                                 // tamaño en bytes
number_format(filesize($ruta), 0, ',', '.');     // 1245 → 1.245
date("d/m/Y", fileatime($ruta));                 // último acceso
date("d/m/Y", filemtime($ruta));                 // última modificación
strtoupper(pathinfo($ruta, PATHINFO_EXTENSION)); // extensión en mayúsculas
```

Copiar, renombrar y borrar:

```php
dirname($destino);              // carpeta de esa ruta
file_exists($origen);           // true si existe
mkdir($carpeta, 0777, true);    // crea la carpeta
copy($origen, $destino);        // copia el fichero
rename($origen, $destino);      // renombra o mueve
unlink($origen);                // borra el fichero
```

## 9. Fecha

```php
date("d");      // día, 2 cifras
date("m");      // mes, 2 cifras
date("y");      // año, 2 cifras
date("H");      // hora, 00 a 23
date("i");      // minutos
date("s");      // segundos
date("dmyHis"); // ejemplo: 191226155630
```

```php
$nombre_fichero = "resultado_" . date("dmyHis") . ".txt";
```

En SQL, `CURDATE()` es la fecha de hoy.

## 10. Excepciones

```php
try {
    if ($nombre == "") {
        throw new Exception("Falta el nombre");
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
```

- `throw` lanza el error y corta el `try`.
- `catch` recoge el error.
- `getMessage()` devuelve el texto del error.

## 11. PDO

```php
try {
    $conn = new PDO("mysql:host=localhost;dbname=empleados;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
```

Consulta preparada:

```php
$stmt = $conn->prepare("SELECT nombre, apellidos FROM empleado WHERE dni = :dni");
$stmt->bindParam(":dni", $dni);
$stmt->execute();
$fila = $stmt->fetch(PDO::FETCH_ASSOC);
$filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

- `prepare` prepara la consulta.
- El nombre del marcador, por ejemplo `:dni`, tiene que ser el mismo en `bindParam`.
- `execute` ejecuta.
- `fetch` devuelve una fila. `fetchAll` devuelve todas.
- `FETCH_ASSOC` devuelve la fila con los nombres de las columnas: `$fila["nombre"]`.

Insertar, actualizar y borrar:

```php
$stmt = $conn->prepare("INSERT INTO departamento (cod_dpto, nombre_dpto) VALUES (:cod_dpto, :nombre_dpto)");
$stmt->bindParam(":cod_dpto", $cod_dpto);
$stmt->bindParam(":nombre_dpto", $nombre_dpto);
$stmt->execute();
```

Transacción:

```php
try {
    $conn->beginTransaction();
    // UPDATE ...
    // INSERT ...
    $conn->commit();
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo $e->getMessage();
}

$conn = null;
```

- `beginTransaction` empieza.
- `commit` guarda los cambios.
- `rollBack` deshace si algo falla.
- `inTransaction()` comprueba si hay una transacción abierta.
- `$conn = null` cierra la conexión.

## 12. Tabla HTML desde PHP

```php
echo "<table border='1'>";
echo "<tr><th>Nombre</th><th>Premio</th></tr>";
foreach ($jugadores as $jugador) {
    echo "<tr>";
    echo "<td>" . $jugador["nombre"] . "</td>";
    echo "<td>" . $jugador["premio"] . "</td>";
    echo "</tr>";
}
echo "</table>";
```