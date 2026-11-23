<?php
declare(strict_types=1);

namespace Requests;
use finfo;

final class UsuarioRequest{
    //Tamaño maximo en MB para la imagen subida
    private const TAM_MAX = 2 * 1024 * 1024;

    //Tipos permitidos
    private const TIPOS = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
    ];

    private ?array $imagen = null;

    /** @var array<string, mixed> datos ya saneados */
    private array $datos = [];

    /** @var array<string, string> mensajes de error, indexados por campo */
    private array $errores = [];

    /** @param array<string, mixed> $entrada el array usuario[...] recibido */
    public function __construct(array $entrada, array $archivo = []){
        $this->sanear($entrada);
        $this->validar();
        $this->validarImagen($archivo);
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

    /** @return array{tmp_name: string, extension: string}|null */
    public function imagen(): ?array{
        return $this->imagen;
    }

    private function validarImagen(array $archivo): void{
        $codigo = $archivo['error'] ?? UPLOAD_ERR_NO_FILE;

        // La imagen es opcional: si no eligió ninguna, no hay nada que validar
        if ($codigo === UPLOAD_ERR_NO_FILE) {
            return;
        }

        // Los datos vienen del cliente: comprobamos tipos antes de fiarnos
        $tmp = $archivo['tmp_name'] ?? null;
        if (!is_int($codigo) || !is_string($tmp)) {
            $this->errores['imagen'] = 'Subida no válida';
            return;
        }

        if ($codigo !== UPLOAD_ERR_OK) {
            $this->errores['imagen'] = match ($codigo){
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La imagen es demasiado grande',
                UPLOAD_ERR_PARTIAL => 'La imagen se subió solo parcialmente',
                default => 'Error al subir la imagen',
            };
            return;
        }

        if (!is_uploaded_file($tmp)) {
            $this->errores['imagen'] = 'Subida no válida';
            return;
        }

        if (($archivo['size'] ?? 0) > self::TAM_MAX) {
            $this->errores['imagen'] = 'La imagen supera los 2 MB';
            return;
        }

        // Tipo REAL según el contenido, no según lo que declara el navegador
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if ($mime === false || !array_key_exists($mime, self::TIPOS)) {
            $this->errores['imagen'] = 'Solo se aceptan imágenes JPG, PNG o GIF';
            return;
        }

        // Todo correcto: guardamos lo necesario para moverla después
        $this->imagen = ['tmp_name' => $tmp, 'extension' => self::TIPOS[$mime]];
    }




    private function sanear(array $entrada): void{
        //Solo aceptamos textos porque el usuario podria manipular la entrada
        $texto = static fn(mixed $v): string => is_string($v) ? trim(strip_tags($v)) : '';

        $this->datos = [
            'nombre'    => $texto($entrada['nombre'] ?? ''),
            'password'  => is_string($entrada['password'] ?? null) ? $entrada['password'] : ''
        ];
    }


    private function validar(): void{
        $d = $this->datos;

        // ---- Nombre de usuario (obligatorio 2-50 caracteres) ------
        if($d['nombre'] === ''){
            $this->errores['nombre'] = "El nombre es obligatorio";
        }
        elseif(mb_strlen($d['nombre']) > 50){
            $this->errores['nombre'] = "El nombre no puede tener mas de 50 caracteres";
        }
       
        //----- Contraseña -----------------
        if($d['password'] === ''){
            $this->errores['password'] = "La contraseña es obligatoria";
        }
        elseif(mb_strlen($d['password']) > 255){
            $this->errores['password'] = "La contraseña no puede tener mas de 255 caracteres";
        }
    }
}