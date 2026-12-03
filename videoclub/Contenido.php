<?php

namespace videoclub;

abstract class Contenido{
    private string $titulo;
    private int $anio;

    public function __construct(string $titulo, int $anio)
    {
        $this->titulo = $titulo;
        $this->anio = $anio;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getAnio(): int {
        return $this->anio;
    }

    abstract public function getDuracion(): int;

}