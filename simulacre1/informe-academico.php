<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        h1 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        p {
            line-height: 1.5;
        }

        .contenedor {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .subtitulo {
            color: #888;
            font-size: 0.9rem;
            margin-top: -10px;
        }

        .resultado {
            background: #f9f9f9;
            border-left: 4px solid #3498db;
            padding: 15px;
            border-radius: 4px;
        }

        footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #aaa;
        }
    </style>
</head>

<body>
    <div class="contenedor">
        <h1>Ejercicio 3</h1>
        <p class="subtitulo">Resultado de la ejecución:</p>

        <div class="resultado">
            <?php 
            $alumnos = [
                ["Nombre" => "Carlos", "Nota" => 6.5],
                ["Nombre" => "Cristina", "Nota" =>8],
                ["Nombre" => "Alberto", "Nota" => 8.5],
                ["Nombre" => "Ana", "Nota" => 4]
                ];

            function estaAprobado(float $nota): string{
                if ($nota >= 5){
                    $resultado = "Aprobado/a";
                } else {
                    $resultado = "Suspenso/a";
                }
                return $resultado;
            }

            function calcularMedia(array $alumnos): float{
                $suma = 0;
                $contador = 0;

                foreach($alumnos as $elemento){
                    $suma = $suma + $elemento["Nota"];
                    $contador = $contador + 1;
                }
                return $suma/$contador;
            }

            function contarAprobados(array $alumnos): int{
                $contarAprobados = 0;

                foreach($alumnos as $elemento){
                    if ($elemento["Nota"] >= 5){
                        $contarAprobados = $contarAprobados + 1;
                    }
                }
                return $contarAprobados;
            }

            function contarSuspensos(array $alumnos): int{
                $contarSuspensos = 0;

                foreach($alumnos as $elemento){
                    if($elemento["Nota"] < 5){
                        $contarSuspensos = $contarSuspensos + 1;
                    }
                }
                return $contarSuspensos;
            }

            //Tabla de resultado

            echo "<p>Tabla de resultados</p>";

            ?>

            <table>
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Nota</th>
                        <th>Situación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($alumnos as $alumno) { ?>
                    <tr>
                        <td><?php echo $alumno["Nombre"] ?></td>
                        <td><?php echo number_format(($alumno["Nota"]), 2); ?></td>
                        <td><?php echo estaAprobado($alumno["Nota"]) ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <p>Número de Aprobados</p>
            <?php echo contarAprobados($alumnos); ?>
            <p>Número de Suspensos</p>
            <?php echo contarSuspensos($alumnos); ?>
            <p>Media del grupo</p>
            <?php echo number_format(calcularMedia($alumnos), 2); ?>
        </div>

        <footer>DWES · Unidad 2</footer>
    </div>
</body>

</html>