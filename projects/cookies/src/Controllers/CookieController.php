<?php
declare(strict_types=1);

namespace Controllers;

use Lib\Pages;

class CookieController{

    public function saludo(): void{
        //Leemos lo que el navegador nos envia
        $recibida = $_COOKIE['saludo'] ?? null;

        //Crear o actualizar la cookie antes de renderizarla en la pagina
        setcookie('saludo', 'hola', [
            'expires' => time() + 3600, //expira en una hora medida en segundos
            'path' => '/',
            'secure' => false, //usar o no HTTPS
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        (new Pages()->render('cookies/saludo', [$recibida => 'recibida']));

    }
}