<?php

namespace videoclub;


class Serie extends Contenido {
    private int $episodios;
    private int $minutosPorEpisodio;

    public function __construct(string $titulo, int $anio, int $episodios, int $minutosPorEpisodio)
    {
        parent::__construct($titulo, $anio);
        $this->episodios = $episodios;
        $this->minutosPorEpisodio = $minutosPorEpisodio;

    }

    
    public function getDuracion(): int
    {
        $a = $this->episodios;
        $b = $this->minutosPorEpisodio;
        $duracionTotal = $a * $b;

        return $duracionTotal;
    }
}