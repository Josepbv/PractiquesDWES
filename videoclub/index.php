<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulacre 2</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="contenedor">
        <h1>Simulacre 2 · Biblioteca</h1>
        <p class="subtitulo">Resultado de la ejecución:</p>

        <div class="resultado">
            <?php

            use videoclub\Pelicula;
            use videoclub\Serie;
            use videoclub\Catalogo;

            include 'Contenido.php';
            include 'Pelicula.php';
            include 'Serie.php';
            include 'Catalogo.php';

            $pelicula1 = new Pelicula('Origen', 2009, 120);
            $pelicula2 = new Pelicula('Walle', 2008, 90);
            $serie1 = new Serie("Breaking Bad", 2008, 60, 50);




            ?>
        </div>

        <footer>DWES · Simulacre</footer>
    </div>
</body>

</html>