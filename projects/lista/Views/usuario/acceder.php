<h1>Inicia sesión con una cuenta ya registrada</h1>

<?php if(isset($errores['login'])): ?>
    <span class="error" style="color: red;"><?= e($errores['login']) ?></span>
<?php endif; ?>

<form method="POST" action="index.php?controller=login&amp;action=procesarInicioSesion">
    <p>
        <label for="nombre">Nombre de usuario: </label><br>
        <input type="text" name="usuario[nombre]" value="<?= e($datos['nombre'] ?? '') ?>">

        <?php if(isset($errores['nombre'])): ?>
            <span class="error" style="color: red;"><?= e($errores['nombre']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="contraseña">Contraseña</label><br>
        <input type="password" name="usuario[contraseña]" value="<?= e($datos['contraseña'] ?? '') ?>">

        <?php if(isset($errores['contraseña'])): ?>
            <span class="error" style="color: red;"><?= e($errores['contraseña']) ?></span>
        <?php endif; ?>
    </p>

    <button type="submit">Iniciar sesión</button>
</form>