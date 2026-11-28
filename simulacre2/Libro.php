<?php

namespace simulacre2;

class Libro{
    private string $nombre;
    private string $descripcion;
    private int $cantidad;
    private float $precio;

    public function __construct(string $nombre, string $descripcion, int $cantidad, float $precio)
    {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->cantidad = max(0, $cantidad);
        $this->precio = max(0, $precio);
    }

    public function getNombre(): string{
        return $this->nombre;
    }

    public function getDescripcion(): string{
        return $this->descripcion;
    }

    public function getCantidad(): int{
        return $this->cantidad;
    }

    public function getPrecio(): float{
        return $this->precio;
    }

    public function mostrarDatos(): void{
        echo "Título: " . $this->nombre . "<br>";
        echo "Descripción: " . $this->descripcion . "<br>";
        echo "Cantidad: " . $this->cantidad . "<br>";
        echo "Precio: " . number_format(($this->precio), 2) . "€<br><br>";
    }
}