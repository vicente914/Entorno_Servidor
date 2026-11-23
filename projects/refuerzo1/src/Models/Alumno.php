<?php
declare(strict_types=1);

namespace Models;

class Alumno{
    
    public function __construct(
        public string $nombre = '',
        public string $apellidos = '',
        public string $fechaNac = '',
        public string $correo = '',
        public array $lenguajes = [],
        public string $comentarios = '',
        public string $password = '',
        public string $passwordAgain = ''
    ){}

    // Método para instanciar el modelo desde un array de datos (ej. desde el Request)
    public static function fromArray(array $data): self {
        return new self(
            $data['nombre'] ?? '',
            $data['apellidos'] ?? '',
            $data['fechaNac'] ?? '',
            $data['correo'] ?? '',
            $data['lenguajes'] ?? [],
            $data['comentarios'] ?? '',
            $data['password'] ?? '',
            $data['passwordAgain'] ?? ''
        );
    }

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getFechaNac(): string { return $this->fechaNac; }
    public function getCorreo(): string { return $this->correo; }
    public function getLenguajes(): array { return $this->lenguajes; }
    public function getComentarios(): string { return $this->comentarios; }
    public function getPassword(): string { return $this->password; }
    public function getPasswordAgain(): string { return $this->passwordAgain; }

    // Método auxiliar para comprobar si un lenguaje específico estaba marcado (útil para los checkboxes)
    public function tieneLenguaje(string $lang): bool {
        return in_array($lang, $this->lenguajes, true);
    }
}