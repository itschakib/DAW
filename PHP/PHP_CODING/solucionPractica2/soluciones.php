<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soluciones</title>
    <?php
    ini_set("display_errors", 1);
    error_reporting(E_ALL);
    ?>
</head>



<?php

// Comprobar que la petición utiliza POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ==========================================
    // EJERCICIO 1 - ALQUILER DE PELÍCULAS
    // ==========================================

    if (
        isset($_POST["ejercicios"]) &&
        $_POST["ejercicios"] == "ej1"
    ) {

        // Array asociativo bidimensional.

        $peliculas = [
            "inception" => [
                "titulo" => "Inception",
                "genero" => "Ciencia Ficción",
                "precio_dia" => 3.50
            ],
            "parasite" => [
                "titulo" => "Parasite",
                "genero" => "Thriller",
                "precio_dia" => 3.00
            ],
            "interstellar" => [
                "titulo" => "Interstellar",
                "genero" => "Ciencia Ficción",
                "precio_dia" => 3.50
            ],
            "joker" => [
                "titulo" => "Joker",
                "genero" => "Drama",
                "precio_dia" => 2.50
            ],
            "avengers" => [
                "titulo" => "Avengers: Endgame",
                "genero" => "Acción",
                "precio_dia" => 4.00
            ]
        ];

        // Array para guardar las películas alquiladas.
        $alquiler = [];

        // Acumulador del precio total.
        $total_general = 0;

        // Comprueba si hay alguna película alquilada.
        $hayAlgo = false;


        // Recorrer todas las películas.

        foreach ($peliculas as $clave => $pelicula) {

            // Recoger los días desde el formulario.
            // Si no existe la clave, usamos 0.

            $dias = $_POST[$clave] ?? 0;


            // Comprobar que los días son numéricos
            // y mayores que cero.

            if (is_numeric($dias) && $dias > 0) {

                $hayAlgo = true;

                // Calcular el precio de esta película.

                $subtotal = $dias * $pelicula["precio_dia"];


                // Guardar la película en el nuevo array.

                $alquiler[$clave] = [
                    "titulo" => $pelicula["titulo"],
                    "genero" => $pelicula["genero"],
                    "precio_dia" => $pelicula["precio_dia"],
                    "dias" => $dias,
                    "subtotal" => $subtotal
                ];


                // Acumular el total a pagar.

                $total_general += $subtotal;
            }
        }


        // Si hay películas alquiladas, mostrar la tabla.

        if ($hayAlgo) {
?>

            <h2>Ticket de alquiler</h2>

            <table border="1">

                <tr>
                    <th>Película</th>
                    <th>Género</th>
                    <th>Precio/día</th>
                    <th>Días</th>
                    <th>Subtotal</th>
                </tr>

                <?php

                // Cada película genera una fila.

                foreach ($alquiler as $peli) {

                ?>

                    <tr>
                        <td><?= $peli["titulo"] ?></td>
                        <td><?= $peli["genero"] ?></td>
                        <td><?= $peli["precio_dia"] ?> €</td>
                        <td><?= $peli["dias"] ?></td>
                        <td><?= $peli["subtotal"] ?> €</td>
                    </tr>

                <?php
                }
                ?>

                <tr>
                    <td colspan="4">
                        <b>TOTAL A PAGAR</b>
                    </td>

                    <td><?= $total_general ?> €</td>
                </tr>

            </table>

            <!-- Contar las películas alquiladas -->

            <p>
                Total de películas alquiladas:
                <?= count($alquiler) ?>
            </p>

        <?php

        } else {

            echo "<p>No has seleccionado ninguna película para alquilar</p>";
        }
    }


    // ==========================================
    // EJERCICIO 2 - LISTADO DE NOTAS DE CLASE
    // ==========================================

    if (
        isset($_POST["ejercicios"]) &&
        $_POST["ejercicios"] == "ej2"
    ) {


        // Array bidimensional de alumnos.

        $alumnos = [
            ["nombre" => "Lucia", "grupo" => "DAW", "nota" => 8.5, "faltas" => 2],

            ["nombre" => "Marcos", "grupo" => "DAM", "nota" => 6, "faltas" => 5],

            ["nombre" => "Andrea", "grupo" => "DAW", "nota" => 9.2, "faltas" => 0],

            ["nombre" => "Pablo", "grupo" => "DAM", "nota" => 4.5, "faltas" => 12],

            ["nombre" => "Carmen", "grupo" => "DAW", "nota" => 6, "faltas" => 3],

            ["nombre" => "Hugo", "grupo" => "DAM", "nota" => 8.5, "faltas" => 1],

            ["nombre" => "Sara", "grupo" => "DAW", "nota" => 3.8, "faltas" => 14],

            ["nombre" => "Diego", "grupo" => "DAM", "nota" => 7.25, "faltas" => 4],

            ["nombre" => "Alba", "grupo" => "DAW", "nota" => 8.5, "faltas" => 1],

            ["nombre" => "Bruno", "grupo" => "DAM", "nota" => 6, "faltas" => 7]
        ];


        // Recoger el grupo seleccionado.

        $filtro = $_POST["grupo"] ?? "todos";

        $listado = [];


        // Comprobar que el filtro sea válido.

        if (
            $filtro != "todos" &&
            $filtro != "DAW" &&
            $filtro != "DAM"
        ) {

            echo "<p style='color:red'>Filtro incorrecto</p>";
        } else {


            // FILTRAR LOS ALUMNOS

            foreach ($alumnos as $alumnito) {

                if (
                    $filtro == "todos" ||
                    $filtro == $alumnito["grupo"]
                ) {

                    $listado[] = $alumnito;
                }
            }


            // ORDENAR EL ARRAY

            // Extraer la columna de notas.
            $col_nota = array_column($listado, "nota");

            // Extraer la columna de nombres.
            $col_nombre = array_column($listado, "nombre");

            // Ordenar primero por nota descendente.
            // Si coinciden, ordenar por nombre ascendente.

            array_multisort(
                $col_nota,
                SORT_DESC,
                $col_nombre,
                SORT_ASC,
                $listado
            );


            // Variables para calcular las estadísticas.

            $posicion = 1;
            $suma = 0;
            $aprobados = 0;
            $suspensos = 0;
            $sinContinua = 0;

        ?>

            <h2>Listado de notas de clase</h2>

            <table border="1">

                <tr>
                    <th>Posición</th>
                    <th>Nombre</th>
                    <th>Grupo</th>
                    <th>Nota</th>
                    <th>Faltas</th>
                    <th>Estado</th>
                </tr>

                <?php

                foreach ($listado as $alumno) {


                    // Acumular las notas para la media.

                    $suma += $alumno["nota"];


                    // Contar aprobados y suspensos.

                    if ($alumno["nota"] >= 5) {

                        $aprobados++;
                    } else {

                        $suspensos++;
                    }


                    // Contar alumnos que pierden
                    // la evaluación continua.

                    if ($alumno["faltas"] > 10) {

                        $sinContinua++;
                    }

                ?>

                    <!-- Mostrar la fila en rojo si
                             tiene más de 10 faltas. -->

                    <tr <?php
                        if ($alumno["faltas"] > 10) {
                            echo "style='color:red'";
                        }
                        ?>>

                        <td><?= $posicion ?></td>
                        <td><?= $alumno["nombre"] ?></td>
                        <td><?= $alumno["grupo"] ?></td>
                        <td><?= $alumno["nota"] ?></td>
                        <td><?= $alumno["faltas"] ?></td>

                        <!-- Operador ternario -->

                        <td>
                            <?= ($alumno["nota"] >= 5)
                                ? "Aprobado" : "Suspenso" ?>
                        </td>

                    </tr>

                <?php

                    $posicion++;
                }

                ?>

            </table>

            <?php

            // CALCULAR EL RESUMEN

            $cantidad = count($listado);

            // Evitar la división entre cero.

            if ($cantidad > 0) {

                $media = round($suma / $cantidad, 2);

                // El mejor alumno está en la posición 0
                // porque el array está ordenado.

                $mejorNombre = $listado[0]["nombre"];
                $mejorNota = $listado[0]["nota"];

            ?>

                <h3>Resumen del listado</h3>

                <p>Número de alumnos: <?= $cantidad ?></p>

                <p>Nota media: <?= $media ?></p>

                <p>Aprobados: <?= $aprobados ?></p>

                <p>Suspensos: <?= $suspensos ?></p>

                <p>
                    Mejor alumno:
                    <?= $mejorNombre ?> -
                    <?= $mejorNota ?>
                </p>

                <p>
                    Alumnos que pierden evaluación continua:
                    <?= $sinContinua ?>
                </p>

<?php

            } else {

                echo "<p>No hay alumnos en el listado</p>";
            }
        }
    }
} else {

    echo "<p>No se ha enviado ningún formulario</p>";
}

?>

<p>
    <a href="practica2.html">Volver a los formularios</a>
</p>


</body>

</html>