<?php
declare(strict_types=1);
use Dotenv\Dotenv;

define('BASE_PATH', dirname(__DIR__));

    require BASE_PATH . '/vendor/autoload.php';
    $dotenv = Dotenv::createImmutable(BASE_PATH);
    $dotenv->safeload();
    $dotenv->required(['DB_HOST', 'DB_DATABASE', 'DB_USER', 'DB_PASSWORD']);

    require BASE_PATH . '/config/config.php';
    //require BASE_PATH . '/src/Lib/Pages.php';
    require BASE_PATH . '/config/routes.php';

    set_exception_handler(function (Throwable $e): void {
        error_log((string) $e); // el detalle, solo al log
        //http_response_code(500);
        new Lib\Pages()->render('error/error404'); // el usuario ve un mensaje genérico
    });

    use Lib\Router;

    Router::dispatch();