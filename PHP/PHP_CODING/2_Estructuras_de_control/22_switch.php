
<?php

// ESTRUCTURA DE UN SWITCH

// switch(valor de una variable){
//     case primer posible valor:
//         ......
//         break;
//     case segundo posible valor:
//         ......
//         break;
//     default:
//         ......
// }
// Without break, PHP continues executing the following cases without checking their conditions again.
 
// SWITCH CON NÚMEROS

function operando($operacion)
{
    switch ($operacion) {

        case 1:
            echo "La operación escogida es la suma<br>";
            break;

        case 2:
            echo "La operación escogida es la resta<br>";
            break;

        case 3:
            echo "La operación escogida es la multiplicación<br>";
            break;

        case 4:
            echo "La operación escogida es la división<br>";
            break;

        default:
            echo "La operación escogida es el módulo<br>";
    }
}

operando(rand(1, 5));
operando(rand(1, 5));
operando(rand(1, 5));
operando(rand(1, 5));
operando(rand(1, 5));


// SWITCH CON CADENAS

// Si entra "lunes" a "viernes":
// "me encantan los X"
// Si entra "finde":
// "VAMOOOO"

$dia1 = "finde";

switch ($dia1) {

    case "finde":
        echo "<p>VAMOOOO</p>";
        break;

    default:
        echo "<p>Me encantan los $dia1</p>";
}
$dia2 = "martes";

// VARIOS CASES PARA LA MISMA ACCIÓN

switch ($dia2) {

    case "lunes": case "martes":
    case "miercoles":
    case "jueves":
    case "viernes":
        echo "<p>Me encantan los $dia2</p>";
        break;

    default:
        echo "<p>VAMOOOO</p>";
}


// SWITCH CON TRUE

// PRIMER CASE:
// El primer número es mayor o igual al segundo
// y el segundo número es menor o igual a 2.
//
// SEGUNDO CASE:
// El primer número es menor que el segundo
// Y el segundo es igual a cinco veces el primero entre dos.

function condiciones($a, $b)
{
    switch (true) {

        case ($a >= $b || $b <= 2):
            echo "<p>Primera condición</p>";
            break;

        case (($a < $b) && ($b == ($a * 5) / 2)):
            echo "<p>Segunda condición</p>";
            break;

        default:
            echo "<p>No se cumple ninguna de las otras dos condiciones</p>";
    }
}

condiciones(4, 5);


// COMPROBAR SI UN NÚMERO ES PAR O IMPAR

$num = rand(1, 100);
switch ($num) {

    case ($num % 2 == 0):
        echo "<h3>El número $num es par</h3>";
        break;

    default:
        echo "<h3>El número $num es impar</h3>";
}

switch (true) {

    case ($num % 2 == 0):
        echo "<h3>El número $num es par</h3>";
        break;

    default:
        echo "<h3>El número $num es impar</h3>";
}


// OTRA FORMA DE COMPROBAR SI ES PAR O IMPAR

$num = rand(1, 100);

$num = $num % 2;

switch ($num) {

    case 0:
        echo "par";
        break;

    default:
        echo "impar";
}

?>
<!-- 
// SWITCH: compara valores utilizando ==, no ===.
// CASE: indica un posible valor o condición.
// BREAK: termina la ejecución del switch.
// DEFAULT: se ejecuta si ningún case coincide.

// Sin break, se ejecutan los siguientes cases sin comprobar sus condiciones.

// switch($variable): compara valores.
// switch(true): permite evaluar condiciones booleanas.

// PHP convierte 0 en false y cualquier número distinto de 0
// en true cuando lo compara con un booleano mediante ==.

// rand(1, 100): genera un número aleatorio entre 1 y 100.

// $num % 2 == 0: número par.
// $num % 2 != 0: número impar.

// Para comprobar condiciones, es mejor utilizar switch(true)
// y evitar comparaciones innecesarias entre números y booleanos.
 -->