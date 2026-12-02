<?php
//========================================================
// CODIGO IMPERACTIVO O TECNICA DE CODIGO ESPAGUETI
//archivo: 01_codigo_imperactivo.php
//=========================================================

// 1. Declaracion de variables de tipo objeto generico (stdClass generico)
$automovil1 = (object) ["marca" => "Toyota", "modelo" => "Corolla"];
$automovil2 = (object) ["marca" => "Hyundai", "modelo" => "Accent Vision"];

// 2. Definicion de funcion global con parametro
function mostrar(object $automovil): void {
    echo "<p>Hola, soy un {$automovil->marca} modelo {$automovil->modelo}</p>";
}

// 3. Invocacion de la funcion pasando cada objeto
mostrar($automovil1);
mostrar($automovil2);
?>