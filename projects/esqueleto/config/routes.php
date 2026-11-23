<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */
use Controllers\HomeController;
use Lib\Router;

Router::add('get', '/', [HomeController::class, 'index']);