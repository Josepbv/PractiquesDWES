<?php

namespace simulacre2;

use simulacre2\Precioable;

abstract class Producto implements Precioable
{

    private string $nombre;
    private string $descripcion;
    private int $cantidad;

    public function __construct(string $nombre, string $descripcion, int $cantidad)
    {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->cantidad = max(0, $cantidad);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    abstract public function getPrecio(): float;

    public function mostrarDatos(): void
    {
        echo "<br>Título: " . $this->nombre . "<br>";
        echo "Descripción: " . $this->descripcion . "<br>";
        echo "Cantidad: " . $this->cantidad . "<br>";
        echo "Precio: " . number_format(($this->getPrecio()), 2) . "€<br>";
    }
}
