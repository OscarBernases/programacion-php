<HTML>
<HEAD><TITLE> EJ8 Arrays Multidimensionales - Notas de alumnos</TITLE></HEAD>
<BODY>
<?php
    // La posición $i de $alumnos y la posición $j de $asignaturas
    // indican en qué celda está la nota: $notas[$i][$j]
    $alumnos = array("Ana", "Luis", "Marta");
    $asignaturas = array("DWES", "DWEC", "DIW", "DAW");
    $notas = array(
        array(8, 7, 9, 6),
        array(5, 6, 4, 7),
        array(10, 8, 7, 9)
    );

    // Datos que se consultan en los apartados a) - d)
    $asignaturaConsulta = "DWES";
    $alumnoConsulta = "Luis";

    // Posición (columna / fila) de la asignatura y del alumno consultados
    $columna = array_search($asignaturaConsulta, $asignaturas);
    $fila = array_search($alumnoConsulta, $alumnos);

    // a) y b) Mayor y menor nota de una asignatura (se recorre la columna)
    $mayor = $notas[0][$columna];
    $alumnoMayor = $alumnos[0];
    $menor = $notas[0][$columna];
    $alumnoMenor = $alumnos[0];

    for ($i = 1; $i < count($alumnos); $i++) {
        if ($notas[$i][$columna] > $mayor) {
            $mayor = $notas[$i][$columna];
            $alumnoMayor = $alumnos[$i];
        }
        if ($notas[$i][$columna] < $menor) {
            $menor = $notas[$i][$columna];
            $alumnoMenor = $alumnos[$i];
        }
    }

    echo "<h3>a) Mayor nota en {$asignaturaConsulta}</h3>";
    echo "{$alumnoMayor} con un {$mayor}";

    echo "<h3>b) Menor nota en {$asignaturaConsulta}</h3>";
    echo "{$alumnoMenor} con un {$menor}";

    // c) y d) Nota más baja y más alta de un alumno (se recorre la fila)
    $notaMin = $notas[$fila][0];
    $materiaMin = $asignaturas[0];
    $notaMax = $notas[$fila][0];
    $materiaMax = $asignaturas[0];

    for ($j = 1; $j < count($asignaturas); $j++) {
        if ($notas[$fila][$j] < $notaMin) {
            $notaMin = $notas[$fila][$j];
            $materiaMin = $asignaturas[$j];
        }
        if ($notas[$fila][$j] > $notaMax) {
            $notaMax = $notas[$fila][$j];
            $materiaMax = $asignaturas[$j];
        }
    }

    echo "<h3>c) Materia con la nota más baja de {$alumnoConsulta}</h3>";
    echo "{$materiaMin} con un {$notaMin}";

    echo "<h3>d) Materia con la nota más alta de {$alumnoConsulta}</h3>";
    echo "{$materiaMax} con un {$notaMax}";

    // e) Media de cada materia (suma de la columna / número de alumnos)
    $mediaMateria = array();
    for ($j = 0; $j < count($asignaturas); $j++) {
        $suma = 0;
        for ($i = 0; $i < count($alumnos); $i++) {
            $suma = $suma + $notas[$i][$j];
        }
        $mediaMateria[$j] = $suma / count($alumnos);
    }

    // f) Media de cada alumno (suma de la fila / número de asignaturas)
    $mediaAlumno = array();
    for ($i = 0; $i < count($alumnos); $i++) {
        $mediaAlumno[$i] = array_sum($notas[$i]) / count($asignaturas);
    }

    // g) Tabla con todos los datos y las medias
    echo "<h3>e), f) y g) Tabla de notas con medias</h3>";
    echo "<table border='1'>";

    echo "<tr><th>Alumno</th>";
    for ($j = 0; $j < count($asignaturas); $j++) {
        echo "<th>{$asignaturas[$j]}</th>";
    }
    echo "<th>Media</th></tr>";

    for ($i = 0; $i < count($alumnos); $i++) {
        echo "<tr><td>{$alumnos[$i]}</td>";
        for ($j = 0; $j < count($asignaturas); $j++) {
            echo "<td>{$notas[$i][$j]}</td>";
        }
        echo "<td>" . number_format($mediaAlumno[$i], 2) . "</td></tr>";
    }

    // Última fila: media de cada materia
    echo "<tr><th>Media</th>";
    for ($j = 0; $j < count($asignaturas); $j++) {
        echo "<td>" . number_format($mediaMateria[$j], 2) . "</td>";
    }
    echo "<td></td></tr>";

    echo "</table>";
?>
</BODY>
</HTML>
