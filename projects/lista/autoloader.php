<?php
declare(strict_types=1);

spl_autoload_register(function (string $clase): void {
    $ruta = __DIR__ . '/src/' . str_replace('\\', '/', $clase) . '.php';
    if (is_file($ruta)) {
        require_once $ruta;
    }
});