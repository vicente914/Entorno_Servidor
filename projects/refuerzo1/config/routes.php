<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */
use Controllers\HomeController;
use Controllers\UsuarioController;
use Lib\Router;

// --------------------- ----------------------------------------------
//EJEMPLO DE SINTAXIS PARA LAS RUTAS   
//----------------------------------------------------------------------

//Router::add('metodo_http', 'url-limpia', [Controlador::class, 'nombreMetodo']);

//Bienvenida (Ruta que solo sirve para testear si el server funcina)
Router::add('get', '/', [HomeController::class, 'index']);

// --------------------- ----------------------------------------------
// Usuario controller
//----------------------------------------------------------------------

//Formulario de inicio de sesion
Router::add('get', 'usuario/formulario', [UsuarioController::class, 'formulario']);

//Respuesta si inicias sesion correctamente
Router::add('post', 'usuario/procesar', [UsuarioController::class, 'procesar']);
Router::add('get', 'usuario/panel', [UsuarioController::class, 'panel']);