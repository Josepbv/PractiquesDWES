<?php

namespace simulacre2;


class Revista extends Producto{
    private float $precio;
    private int $numeroEdicion;

    public function __construct(string $nombre, string $descripcion, int $cantidad, float $precio, int $numeroEdicion)
    {
        parent::__construct($nombre, $descripcion, $cantidad);
        $this->precio = max(0, $precio);
        $this->numeroEdicion = max(0, $numeroEdicion);
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getNumeroEdicion(): int{
        return $this->numeroEdicion;
    }


    public function mostrarDatos(): void
    {
        parent::mostrarDatos();
        echo "Número de edición: " . $this->numeroEdicion . "<br>";
    }

}