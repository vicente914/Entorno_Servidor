<?php
declare(strict_types=1);

namespace Controllers;

use Lib\Pages;

class HomeController
{
    public Pages $pagina;

    public function __construct(){
        $this->pagina = new Pages();
    }

    public function index(): void{
        $this->pagina->render('home/index');
    }
}