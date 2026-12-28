<h1>Inicia sesión con una cuenta ya registrada</h1>

<form method="POST" action="index.php?controller=login&amp;action=procesarInicioSesion">
    <p>
        <label for="nombre">Nombre de usuario: </label><br>
        <input type="text" name="usuario[nombre]">
    </p>

    <p>
        <label for="contraseña">Contraseña</label><br>
        <input type="text" name="usuario[contraseña]">
    </p>

    <button type="submit">Iniciar sesión</button>
</form>