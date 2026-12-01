```php
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bucles</title>
</head>

<body>

    <h1>Bucles</h1>

    <p>
        Un bucle repite un bloque de código tantas veces como nosotros queramos.
        El número de iteraciones dependerá de la condición que definamos y de
        cómo interactúa dicha condición con la variable.
    </p>


    <?php

    // 1. WHILE

    $numero = 5;

    while ($numero <= 12) {

        echo "El valor de numero es: $numero<br>";

        $numero += 2;
    }

    echo $numero . "<br>";


    // 2. DO-WHILE

    // Partiendo del número 9 hacia abajo,
    // mostrar todos los números pares hasta llegar al cero sin incluirlo.

    $n = 9;

    if ($n % 2 != 0) {
        $n--;
    }

    do {

        echo "$n es par<br>";

        $n -= 2;

    } while ($n > 0);


    // 3. FOR

    for ($i = 0; $i <= 10; $i++) {

        echo "<p id='parrafo$i'>Estamos en el párrafo número $i</p>";
    }


    // 4. BUCLES ANIDADOS

    for ($i = 0; $i < 4; $i++) {

        for ($j = 0; $j < 4; $j++) {

            echo "[$i,$j]";
        }

        echo "<br>";
    }


    // 5. FOREACH


    // 6. GENERAR HTML CON UN BUCLE

    echo "<h2>Generar una lista HTML con un bucle</h2>";

    $numero = 1;

    ?>

    <ul>

        <?php

        while ($numero <= 10) {

        ?>

            <li>Mi número es el <?php echo $numero; ?></li>

        <?php

            $numero++;
        }

        ?>

    </ul>

</body>

</html>
// WHILE:
// Comprueba la condición antes de ejecutar.
// Puede ejecutarse cero o más veces.

// DO-WHILE:
// Comprueba la condición después de ejecutar.
// Se ejecuta como mínimo una vez.
// Termina con while(condicion);

// FOR:
// for(inicializacion; condicion; actualizacion)
// Se utiliza normalmente cuando conocemos las iteraciones.

// BUCLES ANIDADOS:
// Un bucle dentro de otro.
// El bucle interior se ejecuta completamente
// por cada iteración del bucle exterior.

// FOREACH:
// Se utiliza para recorrer los elementos de un array.

// BUCLE INFINITO:
// Ocurre cuando la condición nunca se vuelve falsa.

// Podemos generar código HTML dinámicamente con bucles.