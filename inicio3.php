
<?php

    include_once "Videoclub.php";

    $videoclub = new Videoclub("VideoClub Kenny");

    // Añadimos productos
    $videoclub->incluirCintaVideo("Los cazafantasmas", 3.5, 107);

    $videoclub->incluirJuego("The Last of Us Part II", 49.99, "PS4", 1, 1);

    $videoclub->incluirDvd("Origen", 15, "es,en,fr", "16:9");

    // Añadimos socios
    $videoclub->incluirSocio("Bruce Wayne");

    $videoclub->incluirSocio("Clark Kent");

    // Listamos productos
    $videoclub->listarProductos();

    // Listamos socios
    $videoclub->listarSocios();

    // Alquilamos productos
    $videoclub->alquilarSocioProducto(1, 1);

    $videoclub->alquilarSocioProducto(1, 2);

?>
