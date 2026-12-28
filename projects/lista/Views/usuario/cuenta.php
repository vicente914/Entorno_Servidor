<h1>Cuenta de usuario</h1>

<p><strong>Nombre: </strong><?= e($usuario->nombre) ?></p>

<p><strong>Lenguajes utilizados: </strong>
    <?= e(implode(',', $usuario->lenguajes)) ?: 'No conoce ningun lenguaje' ?>
</p>

<p>
    <a href="index.php?controller=home&amp;action=bienvenida">Volver al inicio</a>
</p>