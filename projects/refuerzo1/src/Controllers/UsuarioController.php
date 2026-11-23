<?php
declare(strict_types=1);

namespace Controllers;

use RuntimeException;
use Lib\Pages;
use Models\Usuario;
use Requests\UsuarioRequest;
use JsonException;

class UsuarioController{
    public Pages $pagina;

    //--- USUARIO DE PRUEBA ----
    //simulamos un login sin tener una base de datos aun
    private const usuario_prueba = 'vicente';
    private const hash_prueba = '$2y$12$ZLrFC1UcSMzvH/dcvq8KDOBALOq0337iDhNaqd8EmKdv9bbTo8MrS';
    private const ruta_log = __DIR__ . '/../../logs/accesos.log';
    private const dir_img = __DIR__ . '/../../public/img/';

    public function __construct(){
        $this->pagina = new Pages();
    }

    public function formulario(): void{
        $this->pagina->render('usuario/formulario', [
            'usuario' => new Usuario(),
            'errores' => []
        ]);
    }

    public function procesar(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            $this->formulario();
            return;
        }

        // Datos de texto ($_POST) y fichero ($_FILES) van al Request por separado
        $entrada = $_POST['usuario'] ?? [];
        $archivo = $_FILES['imagen'] ?? [];
        $request = new UsuarioRequest(
            is_array($entrada) ? $entrada : [],
            is_array($archivo) ? $archivo : []
        );

        // Datos o imagen inválidos: repintamos el formulario con errores y solo el nombre
        if(!$request->esValido()){
            $this->pagina->render('usuario/formulario', [
                'usuario' => new Usuario(nombre: $request->datos()['nombre']),
                'errores' => $request->errores()
            ]);
            return;
        }

        $datos = $request->datos();

        $nombreOk   = $datos['nombre'] === self::usuario_prueba;
        $passwordOk = password_verify($datos['password'], self::hash_prueba);
        $exito      = $nombreOk && $passwordOk;

        $this->registrarIntento($datos['nombre'], $exito);

        if(!$exito){
            $this->pagina->render('usuario/formulario', [
                'usuario' => new Usuario(nombre: $datos['nombre']),
                'errores' => ['login' => 'Usuario o contraseña incorrectos']
            ]);
            return;
        }

        try {
            // Ruta del archivo JSON de usuarios activos/registrados
            $rutaJson = __DIR__ . '/../../logs/ultimo_usuario.json';

            // 1. Convertir el array asociativo $datos a formato JSON (con opciones limpias y seguras de PHP 8)
            $jsonString = json_encode(
                [
                    'nombre' => $datos['nombre'],
                    'fecha_acceso' => date('c'),
                    'estado' => 'Autenticado con éxito'
                ],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );

            // 2. Almacenar de forma persistente con bloqueo exclusivo (LOCK_EX)
            if (file_put_contents($rutaJson, $jsonString, LOCK_EX) === false) {
                throw new RuntimeException('No se pudo guardar el archivo JSON de usuario');
            }

        } 
        catch (JsonException $e){
            // Control de error de codificación JSON
            error_log("Error JSON encode: " . $e->getMessage());
        }

        // Solo guardamos la imagen si el login es correcto
        $imagen = $request->imagen();
        if($imagen !== null){
            $this->guardarImagen($imagen);
        }

        header('Location: ' . BASE_URL . 'usuario/panel', true, 303);
        exit;
    }

    public function panel(): void{
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        $rutaJson = __DIR__ . '/../../logs/ultimo_usuario.json';
        $datosUsuarioJson = [];

        try{
            // 1. Leer el archivo JSON si existe
            if (file_exists($rutaJson)){
                $contenidoJson = file_get_contents($rutaJson);
                
                if ($contenidoJson !== false) {
                    // 2. Decodificar mediante json_decode con associative: true (PHP 8)
                    $datosUsuarioJson = json_decode(
                        $contenidoJson, 
                        associative: true, 
                        flags: JSON_THROW_ON_ERROR
                    );
                }
            }
        } 
        catch (JsonException $e) {
            // Manejo limpio de errores de sintaxis o decodificación JSON
            $errorJson = "Error al leer los datos JSON: " . $e->getMessage();
        }
        
        // glob() devuelve false si falla, de ahí el ?: []
        $imagenes = array_map('basename', glob(self::dir_img . '*') ?: []);

        // 3. Renderizamos la información en la vista pasando los datos decodificados
        $this->pagina->render('usuario/respuestaForm', [
        'imagenes' => $imagenes,
        'usuarioJson' => $datosUsuarioJson,
        'errorJson' => $errorJson ?? null
    ]);
    }

    // Mueve el archivo temporal a su sitio definitivo
    private function guardarImagen(array $imagen): void{
        if(!is_dir(self::dir_img)){
            mkdir(self::dir_img, 0755, true);
        }

        // Nombre propio, único e impredecible; extensión sacada del MIME real
        $nombre = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $imagen['extension'];

        if(!move_uploaded_file($imagen['tmp_name'], self::dir_img . $nombre)){
            throw new RuntimeException('No se pudo guardar la imagen');
        }
    }

    private function registrarIntento(string $nombre, bool $exito): void{
        // Quitamos saltos de línea para que no se puedan falsificar líneas del log
        $nombreLimpio = str_replace(["\r", "\n"], ' ', $nombre);

        $linea = date('c') . ' | ' . $nombreLimpio . ' | ' . ($exito ? 'OK' : 'FALLO') . "\n";

        $resultado = file_put_contents(self::ruta_log, $linea, FILE_APPEND | LOCK_EX);

        if($resultado === false){
            throw new RuntimeException('No se pudo escribir en el log de accesos');
        }
    }

    public function verLog(): void{
        $f = fopen(self::ruta_log, 'r')
            ?: throw new RuntimeException('No se pudo abrir el log');

        echo '<pre>';
        try{
            while(($linea = fgets($f)) !== false){
                echo htmlspecialchars(rtrim($linea)), "\n";
            }
        }
        finally{
            fclose($f);
        }
        echo '</pre>';
    }
}