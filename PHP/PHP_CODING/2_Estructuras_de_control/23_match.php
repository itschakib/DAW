<?php

// MATCH: estructura que compara valores y devuelve un resultado.
// Utiliza siempre una comparación estricta (===).
// No necesita case ni break.
// Disponible desde PHP 8.0.

$dia = 2;

$res = match ($dia) {

    // Si $dia === 2, devuelve el primer mensaje.
    2 => "El martes es par",

    // Si $dia === 5, devuelve el segundo mensaje.
    5 => "El viernes es impar",

    // Si ningún valor coincide, devuelve este mensaje.
    default => "No se ha escogido ninguna de las opciones"

}; // Es obligatorio cerrar la asignación con ;

echo $res;

// match compara de forma estricta (===).
// Devuelve un valor que podemos guardar en una variable.
// No necesita case ni break.
// Utiliza => para asignar el resultado y comas para separar opciones.
// Podemos agrupar varios valores en una misma opción.
// Si no hay coincidencia ni default, se produce UnhandledMatchError.
?>