<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */
use Controllers\CarritoController;
use Lib\Router;

Router::add('get', '/', [CarritoController::class, 'index']); //Mostramos el formulario
Router::add('post', 'agregar', [CarritoController::class, 'agregar']); //Agregamos al carrito un producto
Router::add('get', 'comprar', [CarritoController::class, 'comprar']); // Muestra vista de resultado