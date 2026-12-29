<?php
declare(strict_types=1);

namespace Requests;

final class LoginRequest{

    //Array donde guardamos los datos del usuario saneados y validados
    private array $datos = [];

    //Array donde guardamos los errores para luego mostrarlos
    private array $errores = [];

    public function __construct(array $entrada){
        $this->sanear($entrada);
        $this->validar();
    }


    public function esValido(): bool{
        return $this->errores === [];
    }

    //Devuelve el array de errores
    public function errores(): array{
        return $this->errores;
    }

    //Devuelve los datos saneados
    public function datos(): array{
        return $this->datos;
    }


    // -------- SANEAMIENTO --------- \\
    private function sanear(array $entrada): void{
        //Con esta function arrow solo aceptamos textos aunque el cliente manipule lo que nos envia
        $texto = static fn(mixed $v): string => is_string($v) ? trim(strip_tags($v)) : '';

        $password = $entrada['contraseña'] ?? '';

        $this->datos = [
            'nombre'    => $texto($entrada['nombre'] ?? ''),
            'contraseña' => is_string($password) ? $password : ''
        ];
    }

    // --------- VALIDACIÓN ------- \\
    private function validar(): void{
        $d = $this->datos;

        // --- Nombre obligatorio
        if($d['nombre'] === ''){
            $this->errores['nombre'] = 'El nombre es obligatorio';
        }


        // --- Contraseña obligatoria
        if($d['contraseña'] === ''){
            $this->errores['contraseña'] = 'La contraseña es obligatoria';
        }
    }
}