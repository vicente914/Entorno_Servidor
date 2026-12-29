<h2>Formulario de registro</h2>
<p>Rellena los siguientes datos para registrarte</p>
<form method="POST" action="index.php?controller=registro&amp;action=procesarRegistro">
    <p>
        <label for="nombre">Nombre de usuario: </label>
        <input type="text" name="usuario[nombre]" id="nombre" value="<?= e($datos['nombre'] ?? '') ?>">

        <?php if(isset($errores['nombre'])): ?>
            <span class="error" style="color: red;"><?= e($errores['nombre']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <?php $marcados = $datos['lenguajes'] ?? [];?>

        <label>Lenguajes con los que has trabajado</label>
        <input type="checkbox" name="usuario[lenguajes][]" value="Java" <?= in_array('Java', $marcados, true) ? 'checked' : '' ?>>Java
        <input type="checkbox" name="usuario[lenguajes][]" value="JavaScript" <?= in_array('JavaScript', $marcados, true) ? 'checked' : '' ?>>JavaScript
        <input type="checkbox" name="usuario[lenguajes][]" value="PHP" <?= in_array('PHP', $marcados, true) ? 'checked' : '' ?>>PHP
        <input type="checkbox" name="usuario[lenguajes][]" value="Python" <?= in_array('Python', $marcados, true) ? 'checked' : '' ?>>Python
    </p>

    <p>
        <label for='contraseña'>Contraseña: </label>
        <input type="password" id="contraseña" name="usuario[contraseña]" value="<?= e($datos['contraseña'] ?? '') ?>">
        
        <?php if(isset($errores['contraseña'])): ?>
            <span class="error" style="color: red;"><?= e($errores['contraseña']) ?></span>
        <?php endif; ?>
    </p>

    <input type="submit" value="Enviar datos">
</form>