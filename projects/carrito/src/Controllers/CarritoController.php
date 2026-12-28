<?php
declare(strict_types=1);

namespace Controllers;

use Models\Producto;
use Models\Carrito;
use Lib\Session;

class CarritoController
{
    public function index(): void
    {
        // Subimos 2 niveles desde Controllers hasta la raíz de 'src' y entramos en 'views'
        require_once dirname(__DIR__, 2) . '/Views/carrito/index.php';
    }

    public function agregar(): void
    {
        Session::iniciar();

        if (isset($_POST['producto'])) {
            $nombre = trim($_POST['producto']['nombre'] ?? '');
            $cantidad = (int) ($_POST['producto']['cantidad'] ?? 1);

            if (!empty($nombre)) {
                $cesta = Session::get('productosEnCesta', []);

                // Si ya existe, sumamos; si no, lo inicializamos
                if (isset($cesta[$nombre])) {
                    $cesta[$nombre] += $cantidad;
                } else {
                    $cesta[$nombre] = $cantidad;
                }

                Session::set('productosEnCesta', $cesta);
            }
        }

        // Redirigimos de vuelta al formulario para poder seguir añadiendo productos
        header('Location: ' . dirname($_SERVER['SCRIPT_NAME']));
        exit;
    }

    public function comprar(): void{
        Session::iniciar();

        // Obtenemos los productos actuales de la sesión
        $productos = Session::get('productosEnCesta', []);

        // Mostramos la vista de la tabla resumen
        require_once dirname(__DIR__, 2) . '/Views/carrito/contenido.php';
        
    }
}