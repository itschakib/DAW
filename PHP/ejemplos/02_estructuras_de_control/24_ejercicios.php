<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        Ejercicio 1. Crea una funcion que haciendo uso de la estructura de control switch muestre por pantalla si una persona es menor de edad, adulta, jubilada o anciana, adulta va de 18 a 67 años, jubilada de 67 hasta los 80 y anciana de 80 para adelante. Hacer una llmada a la funcion con un número rando del 1 a 100. IMPORTANTE: Controlar que el numero nunca pueda ser negativo.
    </p>
    
    <p>
        Ejercicio 2. Crear una funcion llamada notas que contenga un parametro decimal. SI la nota es menor que 5, se mostrara por pantalla la palabra "suspenso". Si la nota está entre 5 y 6, se mostrara "Aprobado", si esta entre 7 u 8 --> "notable" y s es 9 o 10 --> "sobresaliente".
    </p>

    <p>
        Ejercicio 3. Crear una funcion llamada meses. que, dependiendo del número que entre y haciendo uso del match, devolverá el nombre del mes correspondiente. IMPORTANTE!!! Controlar que el numero no sea menor a 1 o mayor a 12.
    </p>

    <p>
        Ejercicio 4. Crea una función, llamada calculadora que tenga 3 parametros. Dos numeros y un String. Usar un switch para mostrar el resultado de la operacion. Las opracines aceptadas serán: suma, resta, multiplicacion y exponenete.
    </p>

    <p>
        Ejercicio 5. Crea una funcion llamada analizarNumero (int $n, int $min, int $max): string que: -devuelva "fuera de rango" si n es menor que el rango minimo o n es mayor que el rango de los border (n=min o n=max) o en el interior.
    </p>

     <p>
        Ejercicio 6. Crea una funcion llamada calcularEnvio (float $peso, bool $express, bollean $internacional) :string que determinara el tipo de tarifa usando un match

        -si el envio es internacional, express y pesa 2 kilos o menos, la tarifa es "Express internacional ligero"

        -si el envio no es internacional, es express y pesa cinco kilos o mas la tarifa es "express nacional"

        -si el envio no es internacional y no es express, la tarifa es "estandar nacional"
        
        -en cualquier otro caso, "caso no contemplado"
        Devuelve ademas un precio base distinto para cada caso (elige tu mismo las cantidades). El texto final debe ser tal que asi:

        Tarifa :x -- Precio: Y€
    </p>

    <p>
        Ejercicio 7. Validacion de fecha: Crear una función que se llame validarFecha($dia, $mes, $anio) ==> devuelve un string;
        Devolvera un string informacndo si la fecha introducida es anterior a la actual, posterior a la actual, o es la fecha de hoy.
        
        Además antes de hacer dicho cálculo, hay que comprobar que la fecha introducida es válida.
        
        NOTA: No metais fechas anteriores a 1970.

        checkdate (mes, dia , anio) comprobar que la fecha tiene el formato correcto.

        date("Y-m-d") => para que me de la fecha actual.
        date(anio, mes, dia) => devuelve la fecha en formato date.
        strtotime(formato date) => el numero de segundos que han pasado desde 1970 hacia delante.
    </p>
    
    <?php
        //EJ1
        $edad = rand(1,100);
        function personas ($edad){
            if($edad < 1){
                echo "<p>ERROR en la edad puesta";
            }
            switch (true){
                case ($edad < 18):
                    echo "<p> $edad = Menor de edad</p>";
                    break;
                case ($edad >= 18 && $edad <= 67):
                    echo "<p>$edad = Adulta</p>";
                    break;
                case ($edad > 67 && $edad <= 80):
                    echo "<p>$edad = Jubilado</p>";
                    break;
                default:
                    echo "<p>$edad = Anciano</p>";
            }
            
        }
        personas($edad);

        //EJ2
        $num = rand(1,10);
        function notas ($num){
            switch (true){
                case ($num < 5):
                    echo "<p>Nota: $num - Suspenso</p>";
                    break;
                case ($num < 7):
                    echo "<p>Nota: $num - Aprobado</p>";
                    break;
                case ($num < 9):
                    echo "<p>Nota: $num - Notable</p>";
                    break;
                case ($num <= 10):
                    echo "<p>Nota: $num - Sobresaliente</p>";
                    break;
                default:
                    echo "<p>Nota: $num - Nota no valida</p>";
            }
        }
        notas($num);

        //EJ3
        $mes = rand(1,12);
        function meses ($mes){
            $res = match ($mes){
                1 => "ENERO",
                2 => "FEBRERO",
                3 => "MARZO",
                4 => "ABRIL",
                5 => "MAYO",
                6 => "JUNIO",
                7 => "JULIO",
                8 => "AGOSTO",
                9 => "SEPTIEMBRE",
                10 => "OCTUBRE",
                11 => "NOVIEMBRE",
                12 => "DICIEMBRE"
            };
            echo "$mes = $res ";
        }
        meses($mes);

        //EJ4
        $num1 = rand(1,100);
        $num2 = rand(1,100);
        $oper = "Exponente";
        function calculator($num1, $num2, $oper){
            switch (true){
                case ($oper == "Suma"):
                    $res = $num1 + $num2;
                    echo "<p>$num1+$num2 = $res</p>";
                    break;
                case ($oper == "Resta"):
                    $res = $num1 - $num2;
                    echo "<p>$num1-$num2 = $res</p>";
                    break;
                case ($oper == "Multiplicacion"):
                    $res = $num1 * $num2;
                    echo "<p>$num1*$num2 = $res</p>";
                    break;
                case ($oper == "Exponente"):
                    $res = $num1 ** $num2;
                    echo "<p>$num1**$num2 = $res</p>";
                    break;
                default:
                    echo "<p>Te has equivocado</p>";
            }
        }
        calculator($num1,$num2, $oper);

        //EJ5
        function analizarNumero($n ,$min, $max){
            if ($n < $min || $n > $max ) {
                return "<p>Fuera de rango ; )</p>";
            }elseif($n === $min || $n === $max){
                return "<p>Numero en el limite</p>";
            }else{
                return "<p>En el interior</p>";
            }
        }
        echo "<p>" .analizarNumero(1, 1, 10). "</p>";

        //EJ6
        function calcularEnvio(float $peso, bool $express, bool $internacional): string{
            $tarifa = match (true){
                $internacional && $express && $peso <= 2 => "Express internacional ligero",
                !$internacional && $express && $peso >= 5 => "Express nacional",
                !$internacional && !$express => "Estandar nacional",
                default => "Caso no contemplado"
            };
            $precio = match ($tarifa){
                "Express internacional ligero" => 30,
                "Express nacional" => 40,
                "Estandar nacional" => 20,
                default => 0
            };
            return "Tarifa: $tarifa -- Precio: $precio €";
        }
        echo "<p>" . calcularEnvio(1.5, true, true) . "</p>";
        echo "<p>" . calcularEnvio(6, true, false) . "</p>";
        echo "<p>" . calcularEnvio(3, false, false) . "</p>"; 

        //EJ 7
        function validarFecha($dia, $mes, $anio): string{
            if($anio < 1970){
                return "ERROR: Fecha introducida invalida, como tu";
            }
            if(!checkdate($mes, $dia, $anio)){
                return "ERROR: La fecha, ($dia, $mes, $anio), no es valida";
            }

            $fecha = date("Y-m-d");
            return $fecha;
            $fechaActual = date("Y-m-d");

            return match (true){
                $fecha < $fechaActual => "La fecha ($fecha) es anterior a la actual",
                $fecha > $fechaActual => "La fecha ($fecha) es posterior a la actual",
                default => "La fecha introducida es la fecha de hoy, mongolo"
            };
        }
        echo "<p>" . validarFecha(15, 5, 2020) . "</p>";
        echo "<p>" . validarFecha(28, 9, 2026) . "</p>";
        echo "<p>" . validarFecha(2, 2, 2030) . "</p>";
        echo "<p>" . validarFecha(31, 2, 2026) . "</p>";
    ?>


</body>
</html>