<?php
declare(strict_types=1);

namespace Models;

class Libro{
    //Constructor con promoción de propiedades
    public function __construct(
        public readonly string $titulo = '',
        public readonly string $autor = '',
        public readonly string $genero = '',
        public readonly int $anio = 0,
        public readonly int $paginas = 0,
        public readonly string $portada = ''
    ){}


    //METODOS
    public static function fromArray(array $data): self {
        return new self(
            $data['titulo'] ?? '',
            $data['autor'] ?? '',
            $data['genero'] ?? '',
            $data['anio'] ?? 0,
            $data['paginas'] ?? 0,
            $data['portada'] ?? ''
        );
    }

    public function existe(array $biblioteca): bool{
        $resultado = false;
        foreach($biblioteca as $libro){
            if($libro['titulo'] === $this->titulo && $libro['autor'] === $this->autor){
                $resultado = true;
            }
        }

        return $resultado;
    }


}