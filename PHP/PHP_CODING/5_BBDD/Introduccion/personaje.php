<?php

// CLASE: Es un molde que permite crear objetos.
// Este fichero define la clase personaje.
// En otro fichero crearemos los objetos utilizando new.

class personaje
{

    // PROPIEDADES:
    // Son los datos o características de cada objeto.
    // public permite acceder a ellas desde fuera de la clase.
    // string e int indican el tipo de dato de cada propiedad.

    public string $nombre;
    public int $vida;
    public int $ataque;


    // CONSTANTE DE CLASE:
    // Es un valor fijo que pertenece a la clase.
    // Todos los personajes tendrán la misma vida máxima.

    const VIDA_MAXIMA = 100;


    // CONSTRUCTOR:
    // Método especial que se ejecuta automáticamente
    // al crear un objeto utilizando new.

    public function __construct($nombre, $ataque)
    {
        // $this hace referencia al objeto actual.
        // -> permite acceder a las propiedades y métodos.

        $this->nombre = $nombre;
        $this->ataque = $ataque;

        // self hace referencia a la propia clase.
        // :: permite acceder a la constante de clase.
        // Todos los personajes empiezan con 100 de vida.

        $this->vida = self::VIDA_MAXIMA;
    }


    // MÉTODO QUE DEVUELVE UN VALOR:
    // Comprueba si el personaje sigue vivo.
    // Devuelve true si tiene vida y false si no tiene vida.

    public function estaVivo()
    {
        return $this->vida > 0;
    }


    // MÉTODO QUE MODIFICA UNA PROPIEDAD:
    // Recibe una cantidad de daño y la resta de la vida
    // del propio personaje.

    public function recibirTorta($danio)
    {
        $this->vida = $this->vida - $danio;

        // Evitamos que la vida sea negativa.

        if ($this->vida < 0) {
            $this->vida = 0;
        }
    }


    // MÉTODO QUE RECIBE OTRO OBJETO:
    // El parámetro $enemigo será otro objeto de la clase.
    // Generamos un daño aleatorio y llamamos a su método.

    public function atacar($enemigo)
    {
        // Daño aleatorio entre 1 y el ataque del personaje.

        $danio = rand(1, $this->ataque);

        // Llamamos al método del enemigo para quitarle vida.

        $enemigo->recibirTorta($danio);

        // Devuelve una descripción del ataque realizado.

        return $this->nombre . " tortea a "
            . $enemigo->nombre . " y le quita "
            . $danio . " de vida ";
    }
}