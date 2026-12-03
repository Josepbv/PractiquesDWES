<?php

namespace videoclub;

class Catalogo{
    private array $contenidos = [];

    public function agregar(Contenido $contenido): void {
        $this->contenidos[] = $contenido;
    }

    public function buscar(string $titulo): ?Contenido{
        $encontrado = null;

        foreach($this->contenidos as $contenido){
            if ($contenido->getTitulo() === $titulo){
                $encontrado = $contenido;
                break;
            }
        }
        return $encontrado;

    }

    public function listar(): array{
        return $this->contenidos;
    }

    public function duracionTotal(): int {
        $duracionTotal = 0;

        foreach($this->contenidos as $contenido){
            $duracionTotal = $duracionTotal + $contenido->getDuracion();
        }
        return $duracionTotal;
    }

}