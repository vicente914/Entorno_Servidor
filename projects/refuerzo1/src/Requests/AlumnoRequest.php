<?php

declare(strict_types=1);

namespace Requests;

use DateTime;

final class AlumnoRequest {

    /** @var array<string, mixed> datos ya saneados */
    private array $datos = [];

    /** @var array<string, string> mensajes de error, indexados por campo */
    private array $errores = [];

    /** @param array<string, mixed> $entrada el array recibido por POST */
    public function __construct(array $entrada){
        $this->sanear($entrada);
        $this->validar();
    }

    public function esValido(): bool{
        return $this->errores === [];
    }
 
    /** @return array<string, string> */
    public function errores(): array{
        return $this->errores;
    }
        
    /** @return array<string, mixed> los datos saneados */
    public function datos(): array{
        return $this->datos;
    }

    private function sanear(array $entrada): void {
        // Función auxiliar para limpiar textos individuales
        $texto = static fn(mixed $v): string => is_string($v) ? trim(strip_tags($v)) : '';

        // Función para sanear el array de checkboxes (lenguajes)
        $saneadorLenguajes = static function(mixed $l): array {
            if (!is_array($l)) {
                return [];
            }
            // Limpiamos cada lenguaje recibido
            return array_map(static fn($item) => is_string($item) ? trim(strip_tags($item)) : '', $l);
        };

        $this->datos = [
            'nombre'        => $texto($entrada['nombre'] ?? ''),
            'apellidos'     => $texto($entrada['apellidos'] ?? ''),
            'fechaNac'      => $texto($entrada['fechaNac'] ?? ''),
            'correo'        => $texto($entrada['correo'] ?? ''),
            'lenguajes'     => $saneadorLenguajes($entrada['lenguajes'] ?? []),
            'comentarios'   => $texto($entrada['comentarios'] ?? ''),
            'password'      => is_string($entrada['password'] ?? null) ? $entrada['password'] : '',
            'passwordAgain' => is_string($entrada['passwordAgain'] ?? null) ? $entrada['passwordAgain'] : ''
        ];
    }

    private function validar(): void {
        $d = $this->datos;

        // --- Nombre (obligatorio, 2-50 caracteres) ---
        if ($d['nombre'] === '') {
            $this->errores['nombre'] = "El nombre es obligatorio.";
        } elseif (mb_strlen($d['nombre']) < 2) {
            $this->errores['nombre'] = "El nombre debe tener al menos 2 caracteres.";
        } elseif (mb_strlen($d['nombre']) > 50) {
            $this->errores['nombre'] = "El nombre no puede superar los 50 caracteres.";
        } elseif (!preg_match('/^[\pL\s\-\'\.]+$/u', $d['nombre'])) {
            $this->errores['nombre'] = "El nombre solo puede contener letras, espacios, guiones y puntos.";
        }

        // --- Apellidos (obligatorio, 2-80 caracteres) ---
        if ($d['apellidos'] === '') {
            $this->errores['apellidos'] = "Los apellidos son obligatorios.";
        } elseif (mb_strlen($d['apellidos']) < 2) {
            $this->errores['apellidos'] = "Los apellidos deben tener al menos 2 caracteres.";
        } elseif (mb_strlen($d['apellidos']) > 80) {
            $this->errores['apellidos'] = "Los apellidos no pueden superar los 80 caracteres.";
        } elseif (!preg_match('/^[\pL\s\-\'\.]+$/u', $d['apellidos'])) {
            $this->errores['apellidos'] = "Los apellidos solo pueden contener letras, espacios, guiones y puntos.";
        }

        // --- Fecha de nacimiento (obligatoria o validada si se indica) ---
        if ($d['fechaNac'] === '') {
            $this->errores['fechaNac'] = "La fecha de nacimiento es obligatoria.";
        } else {
            $fecha = DateTime::createFromFormat('Y-m-d', $d['fechaNac']);
            if (!$fecha || $fecha->format('Y-m-d') !== $d['fechaNac']) {
                $this->errores['fechaNac'] = "La fecha de nacimiento no es válida. Formato esperado: AAAA-MM-DD.";
            } elseif ($fecha > new DateTime('today')) {
                $this->errores['fechaNac'] = "La fecha de nacimiento no puede ser futura.";
            } elseif ($fecha < new DateTime('1900-01-01')) {
                $this->errores['fechaNac'] = "La fecha de nacimiento no puede ser anterior a 1900.";
            }
        }

        // --- Correo (obligatorio, formato válido, máx. 255 caracteres) ---
        if ($d['correo'] === '') {
            $this->errores['correo'] = "El correo es obligatorio.";
        } elseif (mb_strlen($d['correo']) > 255) {
            $this->errores['correo'] = "El correo no puede superar los 255 caracteres.";
        } elseif (!filter_var($d['correo'], FILTER_VALIDATE_EMAIL)) {
            $this->errores['correo'] = "El formato del correo no es válido.";
        }

        // --- Lenguajes (opcional, pero validamos que los valores estén permitidos) ---
        $lenguajesPermitidos = ['C++', 'Python', 'Java', 'JavaScript'];
        foreach ($d['lenguajes'] as $lang) {
            if (!in_array($lang, $lenguajesPermitidos, true)) {
                $this->errores['lenguajes'] = "Se ha seleccionado un lenguaje no válido.";
                break;
            }
        }

        // --- Comentarios (opcional, máx. 500 caracteres) ---
        if ($d['comentarios'] !== '' && mb_strlen($d['comentarios']) > 500) {
            $this->errores['comentarios'] = "Los comentarios no pueden superar los 500 caracteres.";
        }

        // --- Contraseña (obligatoria, 8-64 caracteres, mayúscula, minúscula y número) ---
        if ($d['password'] === '') {
            $this->errores['password'] = "La contraseña es obligatoria.";
        } elseif (mb_strlen($d['password']) < 8) {
            $this->errores['password'] = "La contraseña debe tener al menos 8 caracteres.";
        } elseif (mb_strlen($d['password']) > 64) {
            $this->errores['password'] = "La contraseña no puede superar los 64 caracteres.";
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,64}$/', $d['password'])) {
            $this->errores['password'] = "La contraseña debe tener al menos una mayúscula, una minúscula y un número.";
        }

        // --- Repetir Contraseña ---
        if ($d['passwordAgain'] === '') {
            $this->errores['passwordAgain'] = "Debes repetir la contraseña.";
        } elseif ($d['password'] !== $d['passwordAgain']) {
            $this->errores['passwordAgain'] = "Las contraseñas no coinciden.";
        }
    }
}   