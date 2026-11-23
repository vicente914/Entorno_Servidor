<?php
declare(strict_types=1);

namespace Models;

class Encuesta{
    public function __construct(
        public string $nombre,
        public string $contrasenia,
    ){}


    //GETTERS
    public function getNombre(){
        return $this->nombre;
    }

    public function getContrasenia(){
        return $this->contrasenia;
    }

    //SETTERS
    public function setNombre(string $nombre){
        $this->nombre = $nombre;
    }

    public function setContrasenia(string $contrasenia){
        $this->contrasenia = $contrasenia;
    }
}