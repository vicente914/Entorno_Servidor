<?php
declare(strict_types=1);

namespace Controllers;
use Core\Pages;
use Models\Usuario;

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

        //Recogemos los datos
        //Esto es peligroso, en realidad se sanea y se valida en vez de hacer esto
        $usuario = Usuario::fromArray($_POST['usuario'] ?? []);

        $this->pagina->render('usuario/cuenta', ['usuario' => $usuario]);
    }
}