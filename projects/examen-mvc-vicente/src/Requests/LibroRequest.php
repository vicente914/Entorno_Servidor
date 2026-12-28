<?php
declare(strict_types=1);

namespace Requests;
use finfo;

final class LibroRequest{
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
            'titulo'    => $texto($entrada['titulo'] ?? ''),
            'autor'     => $texto($entrada['autor'] ?? ''),
            'anio'      => $texto($entrada['anio'] ?? ''),
            'paginas'   => $texto($entrada['paginas'] ?? ''),
        ];
    }


    private function validar(): void{
        $d = $this->datos;

        // ---- Titulo ------
        if($d['titulo'] === ''){
            $this->errores['titulo'] = "El titulo es obligatorio";
        }
        elseif(mb_strlen($d['titulo']) > 100){
            $this->errores['titulo'] = "El titulo no puede tener mas de 100 caracteres";
        }
       
        //----- autor -----------------
        if($d['autor'] === ''){
            $this->errores['autor'] = "El autor es obligatorio";
        }
        elseif(mb_strlen($d['autor']) > 50){
            $this->errores['autor'] = "El nombre de autor no puede tener mas de 50 caracteres";
        }

        //----- autor -----------------
        if($d['anio'] === ''){
            $this->errores['anio'] = "El año de edición es obligatorio";
        }
        elseif(mb_strlen($d['anio']) > 5){
            $this->errores['anio'] = "El año de edición no puede tener mas de 4 digitos caracteres";
        }

        //----- autor -----------------
        if($d['paginas'] === ''){
            $this->errores['paginas'] = "El autor es obligatorio";
        }
        elseif(mb_strlen($d['paginas']) > 5){
            $this->errores['paginas'] = "El numero de paginas no puede ser mayor a 4 digitos";
        }
    }
}