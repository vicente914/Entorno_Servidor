<?php
declare(strict_types=1);

namespace Models;

class Usuario{

    public function __construct(
        public string $nombre = '',
        public string $password = ''
    ){}


    // Método para instanciar el modelo desde un array de datos (ej. desde el Request)
    public static function fromArray(array $data): self {
        return new self(
            $data['nombre'] ?? '',
            $data['password'] ?? ''
        );
    }
}