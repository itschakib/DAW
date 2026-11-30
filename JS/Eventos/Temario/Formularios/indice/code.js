let formu = document.getElementById("formu");

/* Colección de elementos del formulario */

console.log(formu.elements[0]);
console.log(formu.elements[1]);
console.log(formu.elements[2]);

/* Métodos del objeto FORM */

// formu.submit();
// formu.reset();

/* Acceso al formulario */

// Forma 1
formu = document.querySelector("form");

// Forma 2
formu = document.getElementsByTagName("form")[0];

// Forma 3
formu = document.getElementById("formu");

// Forma 4
formu = document.forms[0];

// Forma 5
formu = document.forms["formulario"];

// Forma 6
formu = document.formulario;

/* Acceso a elementos del formulario */

// Por posición
console.log(formu.elements[0]);

// Por nombre
console.log(formu.nombre);

// Por nombre utilizando corchetes
console.log(formu["nombre"]);

/* Obtener el contenido introducido por el usuario */

function mostrar() {
    console.log(formu.nombre.value);
}