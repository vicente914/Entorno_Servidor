<?php
define('BASE_PATH', dirname(__DIR__));

    require BASE_PATH . '/autoloader.php';
    require BASE_PATH . '/config/config.php';
    require BASE_PATH . '/src/Lib/Pages.php';

    use Controllers\FrontController;
    FrontController::main();