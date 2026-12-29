<?php
declare(strict_types=1);

namespace Controllers;
use Core\Pages;
use Models\Usuario;
use Requests\RegistroRequest;

class RegistroController{
    private Pages $pagina;

    public function __construct(){
        $this->pagina = new Pages();
    }

    /**Mostramos el formulario de registro */
    public function formularioRegistro(): void{
        $this->pagina->render('usuario/registro');
    }

    /**Recogemos los datos y procesamos el resultado */
    public function procesarRegistro(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            $this->formularioRegistro();
            return;
        }

        $entrada = $_POST['usuario'] ?? [];
        $request = new RegistroRequest(is_array($entrada) ? $entrada : []);

        //Si hay errores, al validar los datos, vuelve a mostrar el formulario junto con los errores
        if(!$request->esValido()){
            $this->pagina->render('usuario/registro' , [
                'errores' => $request->errores(),
                'datos' => $request->datos()
                ]);
            return;
        }

        $usuario = Usuario::fromArray($request->datos());
        $this->pagina->render('usuario/cuenta', ['usuario' => $usuario]);


    }
}