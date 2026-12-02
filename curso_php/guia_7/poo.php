<?php
//=============================================================================
//PROGRAMACION ORIENTADA A OBJETOS (POO)
// archivo: poo.php
//=============================================================================
// 1. Declaracion de la clase (modelo o plantilla)
class Automovil{
    // Propiedades: caracteristicas de la entidad
    public string $marca;
    public string $modelo;

    // Metodo que opera sobre el objeto actual mediante $this
    public function mostrar() {
        echo "<p>Hola, soy un {$this->marca} modelo {$this->modelo}</p>";
    }
}

// 2. Instanciacion del primer objeto (toyota corolla)
$a = new Automovil();
$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->mostrar();

// 3. Instanciacion del segundo objeto (hyundai accet vision)
$b = new Automovil();
$b->marca = "Hyundai";
$b->modelo = "Accent Vision";
$b->mostrar();

// 4. Instanciacion del tercer objeto (demostracion de abstraccion)
$c = new Automovil();
$c->marca = "Mazda";
$c->modelo = "Mazda 2";
$c->mostrar();
?>