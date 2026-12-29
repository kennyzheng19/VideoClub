
<?php

    include_once "Soporte.php";
    include_once "CintaVideo.php";
    include_once "Dvd.php";
    include_once "Juego.php";
    include_once "Cliente.php";

    class Videoclub {

        private $nombre;
        private $productos = array();
        private $numProductos;
        private $socios = array();
        private $numSocios;

        public function __construct($nombre) {
            $this->nombre = $nombre;
            $this->numProductos = 0;
            $this->numSocios = 0;
        }

        // Método privado para incluir productos
        private function incluirProducto(Soporte $producto) {
            $this->productos[] = $producto;
            $this->numProductos++;
        }

        // Incluir una cinta de vídeo
        public function incluirCintaVideo($titulo, $precio, $duracion) {

            $cinta = new CintaVideo(
                $titulo,
                $this->numProductos + 1,
                $precio,
                $duracion
            );

            $this->incluirProducto($cinta);
        }

        // Incluir un DVD
        public function incluirDvd($titulo, $precio, $idiomas, $pantalla) {

            $dvd = new Dvd(
                $titulo,
                $this->numProductos + 1,
                $precio,
                $idiomas,
                $pantalla
            );

            $this->incluirProducto($dvd);
        }

        // Incluir un videojuego
        public function incluirJuego($titulo, $precio, $consola, $minJ, $maxJ) {

            $juego = new Juego(
                $titulo,
                $this->numProductos + 1,
                $precio,
                $consola,
                $minJ,
                $maxJ
            );

            $this->incluirProducto($juego);
        }

        // Incluir un socio
        public function incluirSocio($nombre, $maxAlquileresConcurrentes = 3) {

            $socio = new Cliente(
                $nombre,
                $this->numSocios + 1,
                $maxAlquileresConcurrentes
            );

            $this->socios[] = $socio;
            $this->numSocios++;

            echo "<br>Socio " . $nombre . " registrado correctamente.";
        }

        // Listar todos los productos
        public function listarProductos() {

            echo "<h3>Productos del videoclub " . $this->nombre . "</h3>";

            foreach ($this->productos as $producto) {
                echo "<hr>";
                $producto->muestraResumen();
            }
        }

        // Listar todos los socios
        public function listarSocios() {

            echo "<h3>Socios del videoclub " . $this->nombre . "</h3>";

            foreach ($this->socios as $socio) {
                echo "<hr>";
                $socio->muestraResumen();
            }
        }

        // Alquilar un producto a un socio
        public function alquilarSocioProducto($numeroCliente, $numeroSoporte) {

            $clienteEncontrado = null;
            $soporteEncontrado = null;

            // Buscamos el cliente
            foreach ($this->socios as $socio) {
                if ($socio->getNumero() == $numeroCliente) {
                    $clienteEncontrado = $socio;
                    break;
                }
            }

            // Buscamos el soporte
            foreach ($this->productos as $producto) {
                if ($producto->getNumero() == $numeroSoporte) {
                    $soporteEncontrado = $producto;
                    break;
                }
            }

            // Comprobamos que existen ambos
            if ($clienteEncontrado == null) {
                echo "<br>El cliente no existe.";
                return false;
            }

            if ($soporteEncontrado == null) {
                echo "<br>El soporte no existe.";
                return false;
            }

            // Realizamos el alquiler
            return $clienteEncontrado->alquilar($soporteEncontrado);
        }
    }

?>
