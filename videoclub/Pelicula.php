<?php

namespace videoclub;


class Pelicula extends Contenido {
    private int $minutos;


    public function __construct(string $titulo, int $anio, int $minutos)
    {
        parent::__construct($titulo, $anio);
        $this->minutos = $minutos;
    }

    public function getDuracion(): int
    {
        return $this->minutos;
    }
}