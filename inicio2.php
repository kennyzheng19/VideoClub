
<?php

    include_once "CintaVideo.php";
    include_once "Dvd.php";
    include_once "Juego.php";
    include_once "Cliente.php";

    // Instanciamos dos clientes
    $cliente1 = new Cliente("Bruce Wayne", 23);
    $cliente2 = new Cliente("Clark Kent", 33);

    // Mostramos los números de los clientes
    echo "<br>El identificador del cliente 1 es: " . $cliente1->getNumero();
    echo "<br>El identificador del cliente 2 es: " . $cliente2->getNumero();

    // Instanciamos algunos soportes
    $soporte1 = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);
    $soporte2 = new Juego("The Last of Us Part II", 26, 49.99, "PS4", 1, 1);
    $soporte3 = new Dvd("Origen", 24, 15, "es,en,fr", "16:9");
    $soporte4 = new Dvd("El Imperio Contraataca", 4, 3, "es,en", "16:9");

    // Alquilamos algunos soportes
    $cliente1->alquilar($soporte1);
    $cliente1->alquilar($soporte2);
    $cliente1->alquilar($soporte3);

    // Intentamos alquilar un soporte que ya tiene
    $cliente1->alquilar($soporte1);

    // Intentamos superar el máximo de alquileres
    $cliente1->alquilar($soporte4);

    // Intentamos devolver un soporte que no tiene
    $cliente1->devolver(4);

    // Devolvemos un soporte que sí tiene
    $cliente1->devolver(2);

    // Alquilamos otro soporte
    $cliente1->alquilar($soporte4);

    // Listamos los alquileres
    $cliente1->listaAlquileres();

    // El segundo cliente no tiene alquileres
    $cliente2->devolver(2);

?>
