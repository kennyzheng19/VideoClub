<?php

class Soporte {

    public $titulo;
    public $numero;
    protected $precio;
    private static $IVA = 0.21;

    public function __construct($titulo, $numero, $precio) {
        $this->titulo = $titulo;
        $this->numero = $numero;
        $this->precio = $precio;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getPrecioConIVA() {
        return $this->precio * (1+ self::$IVA);
    }

    public function muestraResumen() {
        echo "<br>Título: ". $this->titulo;
        echo "<br>Número: ". $this->numero;
        echo "<br>Precio: ". $this->precio . " €";
    }

    public function getNumero() {
        return $this->numero;
    }

}
?>