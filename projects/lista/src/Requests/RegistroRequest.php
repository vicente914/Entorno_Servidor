<?php
declare(strict_types=1);

namespace Requests;

final class RegistroRequest{

    //Lista de lenguajes utilizados por el usuario
    public const array LENGUAJES = ['Java', 'JavaScript', 'PHP', 'Python'];

    //Array donde guardamos los datos saneado y validados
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

    //--------SANEAMIENTO-----------\\
    private function sanear(array $entrada): void{
        //Con esta function arrow solo aceptamos textos aunque el cliente manipule lo que nos envia
        $texto = static fn(mixed $v): string => is_string($v) ? trim(strip_tags($v)) : '';

        // Si no es un array usamos uno vacio
        $lenguajes = $entrada['lenguajes'] ?? [];

        //Quitamos del array lo que no sea texto
        $lenguajes = array_filter($lenguajes, 'is_string');

        //Dejamos solo los que estan en nuestra lista de lenguajes
        $lenguajes = array_values(array_intersect(self::LENGUAJES, $lenguajes));

        $password = $entrada['contraseña'] ?? '';

        $this->datos = [
            'nombre'    => $texto($entrada['nombre'] ?? ''),
            'lenguajes' => $lenguajes,
            'contraseña' => is_string($password) ? $password : ''
        ];
    }
}