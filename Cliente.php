<?php

class Cliente {
    
    public $nombre;
    private $numero;
    private $maxAlquilerConcurrente;
    private $numSoportesAlquilados;
    private $soportesAlquilados = array()
    
    public function __construct($nombre, $numero, $maxAlquilerConcurrente = 3) {
        $this->nombre = $nombre;
        $this->numero = $numero;
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
        $this->numSoportesAlquilados = 0;
    }

    public function getNumero() {
        return $this->numero;
    }

    public function setNumero($numero) {
        $this->numero = $numero;
    }

    public function getNumSoportesAlquilados() {
        return $this->numSoportesAlquilados;
    }

    public function muestraResumen() {
        echo "<br>Nombre: " . $this->nombre;
        echo "<br>Alquileres realizados: " . count($this->soportesAlquilados);
    }


}

?>