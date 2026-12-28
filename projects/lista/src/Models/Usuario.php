<?php
declare(strict_types=1);

namespace Models;

class Usuario{
    public function __construct(
        public private(set) string $nombre = '',
        public private(set) array $lenguajes = [],
        private string $contraseña = ''
    ){}


    public static function fromArray(array $datos): self{
        return new self(
            nombre: trim($datos['nombre'] ?? ''),
            lenguajes: $datos['lenguajes'] ?? [],
            contraseña: password_hash($datos['contraseña'], PASSWORD_BCRYPT)
        );
    }
}