<?php
declare(strict_types=1);

namespace Controllers;
use Core\Pages;
use Models\Usuario;

class RegistroController{
    private Pages $pagina;

    public function __construct(){
        $this->pagina = new Pages();
    }

    /**Mostramos el formulario de registro */
    public function formularioRegistro(){
        $this->pagina->render('usuario/registro');
    }

    /**Recogemos los datos y procesamos el resultado */
    public function procesarRegistro(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            $this->formularioRegistro();
            return;
        }

        //Recogemos los datos
        //Esto es peligroso, en realidad se sanea y se valida en vez de hacer esto
        $usuario = Usuario::fromArray($_POST['usuario'] ?? []);

        $this->pagina->render('usuario/cuenta', ['usuario' => $usuario]);
    }
}