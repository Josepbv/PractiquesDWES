<?php

namespace simulacre2;


class Libro extends Producto{
    private float $precio;

    public function __construct(string $nombre, string $descripcion, int $cantidad, float $precio)
    {
        parent::__construct($nombre, $descripcion, $cantidad);
        $this->precio = max(0, $precio);
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

}