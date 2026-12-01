
<?php

// ESTRUCTURAS DE CONTROL CONDICIONALES
// Permiten ejecutar código dependiendo de una condición.
// La condición se evalúa como true o false.

$a = 1;


// ==================== IF ====================

// IF: ejecuta el código si la condición es verdadera.

// Primera forma: con llaves (la más habitual).

if ($a > 0) {
    echo "<p>El número es positivo</p>";
}


// Segunda forma: sin llaves.
// Solo permite controlar una instrucción.

if ($a > 0)
    echo "<p>El número es positivo</p>";


// Tercera forma: sintaxis alternativa.
// Se utiliza especialmente al combinar PHP con HTML.

if ($a > 0):
    echo "<p>El número es positivo</p>";
endif;


// ==================== IF ELSE ====================

// IF: se ejecuta si la condición es true.
// ELSE: se ejecuta si la condición es false.

// Primera forma: con llaves.

if ($a > 0) {
    echo "<p>El número es positivo</p>";
} else {
    echo "<p>El número es cero o negativo</p>";
}


// Segunda forma: sin llaves.

if ($a > 0)
    echo "<p>El número es positivo</p>";
else
    echo "<p>El número es cero o negativo</p>";


// Tercera forma: sintaxis alternativa.

if ($a > 0):
    echo "<p>El número es positivo</p>";
else:
    echo "<p>El número es cero o negativo</p>";
endif;


// ==================== IF ELSEIF ELSE ====================

// IF: comprueba la primera condición.
// ELSEIF: comprueba otra condición si las anteriores son falsas.
// ELSE: se ejecuta si ninguna condición es verdadera.
// Solo se ejecuta el primer bloque cuya condición sea verdadera.

// Primera forma: con llaves.

if ($a > 0) {
    echo "<p>El número es positivo</p>";
} elseif ($a === 0) {
    echo "<p>El número es cero</p>";
} else {
    echo "<p>El número es negativo</p>";
}


// Segunda forma: sin llaves.

if ($a > 0)
    echo "<p>El número es positivo</p>";
elseif ($a === 0)
    echo "<p>El número es cero</p>";
else
    echo "<p>El número es negativo</p>";


// Tercera forma: sintaxis alternativa.

if ($a > 0):
    echo "<p>El número es positivo</p>";
elseif ($a === 0):
    echo "<p>El número es cero</p>";
else:
    echo "<p>El número es negativo</p>";
endif;

?>
