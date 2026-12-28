<?php
declare(strict_types=1);

namespace Controllers;

use Core\Pages;

final class ErrorController
{
    public static function show_error404(): void
    {
        http_response_code(404); // antes de imprimir cualquier HTML

        $pagina = new Pages();
        $pagina->render('error/404');
    }
}