<?php
declare(strict_types=1);

namespace Controller;

use Lib\Pages;
use Models\Encuesta;

class EncuestaController{
    public Pages $pagina;
    public Encuesta $encuesta;

    public function __construct(){
        $this->pagina = new Pages();
    }

    public function formulario(){
        $this->pagina->render('encuesta/formulario');
    }
}