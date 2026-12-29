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

    // Comprueba si el soporte ya está alquilado
    public function tieneAlquilado(Soporte $s): bool {
        foreach ($this->soportesAlquilados as $soporte) {
            if ($soporte === $s) {
                return true;
            }
        }

        return false;
    }

    // Alquila un soporte
    public function alquilar(Soporte $s): bool {

        if ($this->tieneAlquilado($s)) {
            echo "<br>El soporte ya está alquilado.";
            return false;
        }

        if ($this->numSoportesAlquilados >= $this->maxAlquilerConcurrente) {
            echo "<br>Has alcanzado el máximo de alquileres permitidos.";
            return false;
        }

        $this->soportesAlquilados[] = $s;
        $this->numSoportesAlquilados++;

        echo "<br>Alquiler realizado correctamente.";
        return true;
    }

    // Devuelve un soporte utilizando su número
    public function devolver(int $numSoporte): bool {

        foreach ($this->soportesAlquilados as $indice => $soporte) {

            if ($soporte->getNumero() == $numSoporte) {

                unset($this->soportesAlquilados[$indice]);

                $this->numSoportesAlquilados--;

                echo "<br>Devolución realizada correctamente.";
                return true;
            }
        }

        echo "<br>El soporte no está alquilado por este cliente.";
        return false;
    }

    // Muestra todos los soportes alquilados
    public function listarAlquileres(): void {

        echo "<br>El cliente " . $this->nombre;
        echo " tiene " . $this->numSoportesAlquilados;
        echo " alquileres:";

        foreach ($this->soportesAlquilados as $soporte) {
            echo "<br>--------------------";
            $soporte->muestraResumen();
        }
    }

    // Alias para el código de prueba del ejercicio
    public function listaAlquileres(): void {
        $this->listarAlquileres();
    }
    
}

?>