<?php
declare(strict_types = 1);

namespace Controllers;

use Lib\Pages;

class ProductoController{
    public Pages $pagina;

    public function __construct(){
        $this->pagina = new Pages();
    }


    public function crearProducto(){
        $this->pagina->render('home/index');
    }
}