<h2>Inicio de sesión</h2>
<?php if(isset($errores['login'])):?>
    <p style="color:red;"><?= htmlspecialchars($errores['login']) ?></p>
<?php endif; ?>

<form method="POST" action="<?= BASE_URL ?>usuario/procesar" enctype="multipart/form-data">
    
    <p>
        <label for="nombre">Nombre: </label>
        <input type="text" id="nombre" name="usuario[nombre]" value="<?= htmlspecialchars($usuario->nombre) ?>">
        <?php if (isset($errores['nombre'])) :?>
            <span style="color: red;"><?= htmlspecialchars($errores['nombre']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="password">Contraseña: </label>
        <input type="password" id="password" name="usuario[password]">
        <?php if(isset($errores['password'])) : ?>
            <span style="color:red;"><?= htmlspecialchars($errores['password']) ?></span>
        <?php endif ;?>
    </p>

    <p>
        <label for="imagen">Subir imagen: </label>
        <input type="file" id="imagen" name="imagen" accept="image/*">
        <?php if (isset($errores['imagen'])): ?>
            <span style="color:red;"><?= htmlspecialchars($errores['imagen']) ?></span>
        <?php endif; ?>
    </p>

  
    
    <button type="submit">Enviar</button>
</form>