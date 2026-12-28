<?php

namespace Models;

final class Producto{
    public function __construct(
    public ?int $id,
    public int $categoriaId,
    public string $nombre,
    public ?string $descripcion,
    public string $precio,
    public ?string $precioOferta,
    public int $stock,
    public bool $activo = true,
    public ?string $imagen = null,
    ){}

    /** El precio de oferta si existe; si no, el precio normal. */
    public function precioFinal(){
        return $this->precioOferta ?? $this->precio;
    }

    public function enOferta(): bool{
        return $this->precioOferta !== null;
    }
}