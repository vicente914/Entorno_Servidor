<h2>Alta alumno</h2>

<form method="POST" action="index.php?controller=alumno&action=procesar">
    <p>
        <label for="nombre">Nombre: </label>
        <input type="text" id="nombre" name="alumno[nombre]" value="<?= htmlspecialchars($alumno->getNombre()) ?>">
        <?php if (isset($errores['nombre'])): ?>
            <span style="color:red;"><?= $errores['nombre'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="apellidos">Apellidos: </label>
        <input type="text" id="apellidos" name="alumno[apellidos]" value="<?= htmlspecialchars($alumno->getApellidos()) ?>">
        <?php if (isset($errores['apellidos'])): ?>
            <span style="color:red;"><?= $errores['apellidos'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="fechaNac">Fecha de nacimiento: </label>
        <input type="date" id="fechaNac" name="alumno[fechaNac]" value="<?= htmlspecialchars($alumno->getFechaNac()) ?>">
        <?php if (isset($errores['fechaNac'])): ?>
            <span style="color:red;"><?= $errores['fechaNac'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="correo">Correo electrónico: </label>
        <input type="email" id="correo" name="alumno[correo]" value="<?= htmlspecialchars($alumno->getCorreo()) ?>">
        <?php if (isset($errores['correo'])): ?>
            <span style="color:red;"><?= $errores['correo'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label>¿Qué lenguajes de programación conoces? </label><br>
        
        <input type="checkbox" name="alumno[lenguajes][]" value="C++" 
            <?= in_array('C++', $alumno->getLenguajes(), true) ? 'checked' : '' ?>> C++
        
        <input type="checkbox" name="alumno[lenguajes][]" value="Python" 
            <?= in_array('Python', $alumno->getLenguajes(), true) ? 'checked' : '' ?>> Python
        
        <input type="checkbox" name="alumno[lenguajes][]" value="Java" 
            <?= in_array('Java', $alumno->getLenguajes(), true) ? 'checked' : '' ?>> Java
        
        <input type="checkbox" name="alumno[lenguajes][]" value="JavaScript" 
            <?= in_array('JavaScript', $alumno->getLenguajes(), true) ? 'checked' : '' ?>> JavaScript

        <?php if (isset($errores['lenguajes'])): ?>
            <br><span style="color:red;"><?= $errores['lenguajes'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="comentarios">Comentarios:</label><br>
        <textarea id="comentarios" name="alumno[comentarios]" cols="30" rows="10"><?= htmlspecialchars($alumno->getComentarios()) ?></textarea>
        <?php if (isset($errores['comentarios'])): ?>
            <br><span style="color:red;"><?= $errores['comentarios'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="password">Contraseña: </label>
        <input type="password" id="password" name="alumno[password]">
        <?php if (isset($errores['password'])): ?>
            <span style="color:red;"><?= $errores['password'] ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="passwordAgain">Repita la contraseña: </label>
        <input type="password" id="passwordAgain" name="alumno[passwordAgain]">
        <?php if (isset($errores['passwordAgain'])): ?>
            <span style="color:red;"><?= $errores['passwordAgain'] ?></span>
        <?php endif; ?>
    </p>

    <button type="submit">Enviar</button>
</form>