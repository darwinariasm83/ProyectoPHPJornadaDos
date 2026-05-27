<?php 
//1. Sintaxis y semantica activamos el  tipado estricto de la version de PHP 8.x

declare(strict_types=1);

//Verificamos los datos que llegan desde el formulario a traves del metodo POST
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //2. RECEPECION Y CONVERSION DE LOS TIPOS DE DATOS (casteo/parseo)
    //?? por si el dato no existe
    $componenteRecibido = $_POST['componente'] ?? '';
    // Convertimos el string en un numero entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //checkbox
    $esInstitucional = isset($_POST['institucional']) ? true : false;

    //Estructuas de control
    //vamos a utilizar una funcion que se llama match (PHP 8.X) es un equivalente a lo que hace un switch
    $precioUnitario = match ($componenteRecibido) {
        'procesador'        => 350.50,
        'ram'               => 85.00,
        'almacenamiento'    => 160.75,
        default             => 0.00,
    };
    //cálculo matemarico con operadors y expresiones
    $subtotal = $precioUnitario * $cantidad;
    //descuento
    $descuento = 0.0;

    //if para la logica del negocio
    if($esInstitucional){
        $descuento = $subtotal * 0.10; //10% de descuento
    }
    //expresion final
    $totalPagar = $subtotal - $descuento;

    //imrpmir la salida de datos utilizando html con php



}

?>