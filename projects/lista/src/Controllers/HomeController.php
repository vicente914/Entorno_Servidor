<?php
declare(strict_types=1);

namespace Controllers;

use Core\Pages;

class HomeController{
    public Pages $pagina;

    public function __construct(){
        $this->pagina = new Pages();
    }

    public function bienvenida(){
        $this->pagina->render('home/bienvenida');
    }
}