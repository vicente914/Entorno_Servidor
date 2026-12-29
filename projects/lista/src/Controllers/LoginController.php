<?php
declare(strict_types=1);

namespace Controllers;
use Core\Pages;
use Models\Usuario;
use Requests\LoginRequest;

class LoginController{
    private Pages $pagina;

    public function __construct(){
        $this->pagina = new Pages();
    }

    /**Formulario para iniciar sesion */
    public function iniciarSesion(){
        $this->pagina->render('usuario/acceder');
    }

    public function procesarInicioSesion(){
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            $this->iniciarSesion();
            return;
        }

        $entrada = $_POST['usuario'] ?? [];
        $request = new LoginRequest(is_array($entrada) ? $entrada : []);

        if(!$request->esValido()){
            $this->pagina->render('usuario/acceder', [
                'datos' => $request->datos(),
                'errores' => $request->errores()
            ]);
            return;
        }

        $datos = $request->datos();

        // 2. Buscar el usuario (PENDIENTE: aún no los guardas)
        $usuario = null;

        if($usuario === null || !$usuario->verificarPassword($datos['contraseña'])){
            $this->pagina->render('usuario/acceder', [
                'datos' => $datos,
                'errores' => ['login' => 'Nombre o contraseña incorrectos'] 
            ]);
            return;
        }

        //$usuario = Usuario::fromArray($request->datos());
        $this->pagina->render('usuario/cuenta', ['usuario' => $usuario]);
    }
}