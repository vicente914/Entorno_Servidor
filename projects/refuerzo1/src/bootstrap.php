<?php
declare(strict_types=1);
define('BASE_PATH', dirname(__DIR__));

    require BASE_PATH . '/autoloader.php';
    require BASE_PATH . '/config/config.php';
    require BASE_PATH . '/src/Lib/Pages.php';
    require BASE_PATH . '/config/routes.php';

    use Lib\Router;

    Router::dispatch();