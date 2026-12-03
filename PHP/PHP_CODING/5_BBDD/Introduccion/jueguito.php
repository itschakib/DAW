
<?php

// IMPORTAR LA CLASE:
// require permite importar el contenido de otro fichero PHP.
// Si el fichero no existe, se detiene la ejecución del programa.

require "personaje.php";


// CREACIÓN DE OBJETOS:
// new crea un objeto a partir de una clase.
// Los argumentos se envían automáticamente al constructor.
// En este caso, recibe el nombre y el ataque.
// La vida se inicializa automáticamente en 100.

$alianza = new personaje("LUKE SKYWALKER", 20);
$imperio = new personaje("Darth Vader", 15);


// ACCEDER A LAS PROPIEDADES:
// Utilizamos el operador -> para acceder a las propiedades
// públicas de cada objeto.

echo "<h2>Den la bienvenida a nuestros luchadores</h2>";

echo $alianza->nombre . ": vida " . $alianza->vida
    . ", ataque " . $alianza->ataque . "<br>";

echo $imperio->nombre . ": vida " . $imperio->vida
    . ", ataque " . $imperio->ataque . "<br>";


// MODIFICAR UNA PROPIEDAD:
// Como ataque es public, podemos modificar su valor
// directamente desde fuera de la clase.

// Luke pasa de tener 20 de ataque a tener 15.

$alianza->ataque = 15;

echo $alianza->nombre
    . " ha perdido ataque por fumar porriyos interestelares."
    . " Su ataque actual es: " . $alianza->ataque . "<br>";


// ACCEDER A UNA CONSTANTE DE CLASE:
// Utilizamos el nombre de la clase seguido del operador ::
// No necesitamos crear un objeto para acceder a la constante.

echo "Todos los combatientes empiezan con "
    . personaje::VIDA_MAXIMA . " de vida<br>";


// LLAMAR A MÉTODOS:
// Utilizamos el operador -> seguido del nombre del método.

echo "<h2>A PEGARSE JULIAS</h2>";


// CONTADOR DE TURNOS:
// Empieza en 1 y aumenta después de cada turno.

$turno = 1;


// BUCLE DEL COMBATE:
// estaVivo() devuelve true si la vida es mayor que 0.
// && exige que los dos personajes estén vivos.
// El combate termina cuando uno de ellos muere.

while ($alianza->estaVivo() && $imperio->estaVivo()) {

    echo "<b>Turno " . $turno . "</b><br>";


    // PRIMER ATAQUE:
    // La alianza llama a su método atacar().
    // El imperio se pasa como objeto enemigo.
    // atacar() modifica la vida del enemigo
    // y devuelve un mensaje describiendo el ataque.

    echo $alianza->atacar($imperio)
        . " (le queda " . $imperio->vida . ")<br>";


    // CONTRAATAQUE:
    // Antes de atacar, comprobamos que el imperio siga vivo.
    // Así evitamos que un personaje muerto pueda contraatacar.

    if ($imperio->estaVivo()) {

        echo $imperio->atacar($alianza)
            . " (le queda " . $alianza->vida . ")<br>";
    }


    // Incrementamos el contador de turnos.

    $turno++;
}


// MOSTRAR EL GANADOR:
// Utilizamos el operador ternario:
// condicion ? valorSiTrue : valorSiFalse;

// ! invierte el resultado de estaVivo().
// Si la alianza no está viva, gana el imperio.
// En caso contrario, gana la alianza.

echo (!$alianza->estaVivo())
    ? "<h3>Ha ganao el mal maligno "
        . $imperio->nombre . "</h3>"
    : "<h3>Ha ganao la droga: "
        . $alianza->nombre . "</h3>";

?>
