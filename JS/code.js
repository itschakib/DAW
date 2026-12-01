
/* =========================================
   TEMA 10 - ELEMENTOS DE FORMULARIO
========================================= */


/* =========================================
   1. ACCESO AL FORMULARIO
========================================= */

// Accedemos al formulario mediante su ID.
let formu = document.getElementById("formu");


/* =========================================
   2. ACCESO A ELEMENTOS DEL FORMULARIO
========================================= */

// Existen diferentes formas de acceder a un elemento.

// Por ID:
let nombre = document.getElementById("nombre");

// Por posición dentro de la colección elements:
nombre = formu.elements[0];

// Por el atributo name (notación punto):
nombre = formu.nombre;

// Por el atributo name utilizando corchetes:
nombre = formu["nombre"];

// Todas estas formas acceden al mismo elemento HTML.


/* =========================================
   3. PROPIEDADES DE LOS ELEMENTOS
========================================= */

// type: devuelve el tipo del elemento.
console.log(nombre.type); // text

// name: devuelve el nombre del elemento.
console.log(nombre.name); // nombre

// id: devuelve el identificador del elemento.
console.log(nombre.id); // nombre

// className: devuelve las clases CSS del elemento.
// IMPORTANTE: en JS se utiliza className, no class.
console.log(nombre.className); // campo

// placeholder: devuelve el texto de ayuda.
console.log(nombre.placeholder); // Tu nombre

// value: devuelve el valor actual del elemento.
console.log(nombre.value); // default

// defaultValue: devuelve el valor predeterminado.
console.log(nombre.defaultValue); // default

// size: indica el tamaño visible del campo.
// No indica la cantidad máxima de caracteres.
console.log(nombre.size);

// disabled: indica si el elemento está desactivado.
// Devuelve un valor booleano: true o false.
console.log(nombre.disabled); // false


/* =========================================
   4. ACCESO A ATRIBUTOS CON getAttribute()
========================================= */

// getAttribute(): permite obtener el valor
// de un atributo HTML.

console.log(nombre.getAttribute("type"));
console.log(nombre.getAttribute("name"));
console.log(nombre.getAttribute("id"));
console.log(nombre.getAttribute("class"));
console.log(nombre.getAttribute("placeholder"));
console.log(nombre.getAttribute("value"));

// Si el atributo no existe, devuelve null.


/* =========================================
   5. DIFERENCIA ENTRE VALUE Y DEFAULTVALUE
========================================= */

/*
    HTML:
    <input type="text" name="nombre" value="default">

    value:
    Devuelve el valor actual introducido por el usuario.

    defaultValue:
    Devuelve el valor predeterminado del elemento.

    EJEMPLO:

    Si el usuario escribe "Hola":

    nombre.value        -> "Hola"
    nombre.defaultValue -> "default"

    Si ejecutamos formu.reset():
    El campo recupera su valor predeterminado.
*/

function mostrar() {

    console.log("Valor actual: " + nombre.value);
    console.log("Valor predeterminado: " + nombre.defaultValue);

    // Obtener el valor de otros elementos.
    console.log("Edad: " + formu.edad.value);
    console.log("Correo: " + formu.correo.value);
    console.log("Fecha: " + formu.fecha.value);
    console.log("Color: " + formu.color.value);
    console.log("Comentario: " + formu.comentario.value);

    // No mostramos contraseñas en la consola.
}


/* =========================================
   6. MÉTODOS DE LOS ELEMENTOS
========================================= */

// focus(): da el foco al elemento.
// Permite colocar el cursor dentro del campo.

function darFoco() {
    nombre.focus();
}


// blur(): quita el foco del elemento.

function quitarFoco() {
    nombre.blur();
}


// select(): selecciona todo el texto de un campo.

function seleccionar() {
    nombre.focus();
    nombre.select();
}


/* =========================================
   7. MODIFICAR PROPIEDADES DESDE JAVASCRIPT
========================================= */

// Descomentar las instrucciones para probarlas.

// Cambiar el valor actual:
// nombre.value = "Nuevo nombre";

// Cambiar el valor predeterminado:
// nombre.defaultValue = "Nuevo valor inicial";

// Cambiar el tipo:
// nombre.type = "password";

// Cambiar el nombre:
// nombre.name = "usuario";

// Cambiar el identificador:
// nombre.id = "nuevoId";

// Cambiar la clase CSS:
// nombre.className = "nuevaClase";

// Cambiar el texto de ayuda:
// nombre.placeholder = "Introduce tu nombre";

// Cambiar el tamaño visible:
// nombre.size = 30;

// Desactivar el elemento:
// nombre.disabled = true;

// Activar el elemento:
// nombre.disabled = false;


/* =========================================
   8. MÉTODOS DEL FORMULARIO
========================================= */

// submit(): envía directamente el formulario.
// No ejecuta la validación HTML ni el evento submit.

// formu.submit();

// reset(): restaura los valores predeterminados.

// formu.reset();

// IMPORTANTE:
// Si ejecutamos estos métodos directamente,
// se ejecutarán al cargar la página.


/* =========================================
   9. PROPIEDADES VS MÉTODOS
========================================= */

/*
    PROPIEDADES:
    Permiten consultar o modificar información.
    No utilizan paréntesis.

    nombre.value
    nombre.defaultValue
    nombre.type
    nombre.disabled

    MÉTODOS:
    Permiten realizar acciones.
    Utilizan paréntesis.

    nombre.focus()
    nombre.blur()
    nombre.select()
    formu.submit()
    formu.reset()
*/
