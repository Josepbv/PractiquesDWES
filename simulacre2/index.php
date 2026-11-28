<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulacre 2</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <div class="contenedor">
        <h1>Simulacre 2 · Biblioteca</h1>
        <p class="subtitulo">Resultado de la ejecución:</p>

        <div class="resultado">
            <?php

            use simulacre2\Libro;
            use simulacre2\Revista;

            include "Precioable.php";
            include "Producto.php";
            include "Libro.php";
            include "Revista.php";
            

            $libro1 = new Libro("El Quijote", "Parodia caballeresca", 4, 24.99);
            $revista1 = new Revista("Science", "Revista científica", 7, 12.99, 234);

            $libro1->mostrarDatos();
            $revista1->mostrarDatos();
            ?>
        </div>

        <footer>DWES · Simulacre</footer>
    </div>
</body>

</html>