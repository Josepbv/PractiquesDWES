<?php

namespace simulacre2;


class Inventario
{
    private array $productos = [];

    public function agregarProducto(Producto $producto): void
    {
        $this->productos[] = $producto;
    }

    public function buscarProducto(string $nombre): ?Producto
    {
        $encontrado = null;

        foreach ($this->productos as $producto) {
            if ($producto->getNombre() === $nombre) {
                $encontrado = $producto;
                break;
            }
        }
        return $encontrado;
    }

    public function eliminarProducto(string $nombre): string
    {
        $mensaje = "<br>No se encontró el producto '{$nombre}'.";

        foreach ($this->productos as $indice => $producto) {
            if ($producto->getNombre() === $nombre) {
                unset($this->productos[$indice]);
                $mensaje = "<br>Producto '{$nombre}' eliminado correctamente.";
                break;
            }
        }
        $this->productos = array_values($this->productos);
        return $mensaje;
    }

    public function listarProductos(): array
    {
        return $this->productos;
    }
}
