<?php
declare(strict_types=1);

namespace Controllers;

use Lib\Pages;
use Models\Alumno;
use Requests\AlumnoRequest;


class AlumnoController{
    
    public Pages $paginas;

    public function __construct(){
        $this->paginas = new Pages();
    }

    public function formulario(){
        $this->paginas->render('alumno/formulario',[
            'alumno' => new Alumno(),
            'errores' => []
        ]);
    }

    public function procesar(): void{
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $this->formulario();
            return;
        }

        $entrada = $_POST['alumno'] ?? [];
        $request = new AlumnoRequest(is_array($entrada) ? $entrada : []);

        if (!$request->esValido()) {
            $this->pagina->render('alumno/formulario', [
                'alumno' => Alumno::fromArray($request->datos()),
                'errores' => $request->errores()
            ]);
            return;
        }

        // Si todo es válido, creamos el alumno definitivo y mostramos una vista de éxito o respuesta
        $alumno = Alumno::fromArray($request->datos());
        
        // Aquí podrías guardar en BD: $alumno->guardar();

        $this->pagina->render('alumno/respuestaForm', ['alumno' => $alumno]);
    }
}