<h2>Formulario de registro</h2>
<p>Rellena los siguientes datos para registrarte</p>
<form method="POST" action="index.php?controller=registro&amp;action=procesarRegistro">
    <p>
        <label for="nombre">Nombre de usuario: </label>
        <input type="text" name="usuario[nombre]" id="nombre">
    </p>

    <p>
        <label>Lenguajes con los que has trabajado</label>
        <input type="checkbox" name="usuario[lenguajes][]" value="Java">Java
        <input type="checkbox" name="usuario[lenguajes][]" value="JavaScript">JavaScript
        <input type="checkbox" name="usuario[lenguajes][]" value="PHP">PHP
        <input type="checkbox" name="usuario[lenguajes][]" value="Python">Python
    </p>

    <p>
        <label for='contraseña'>Contraseña: </label>
        <input type="password" id="contraseña" name="usuario[contraseña]">
    </p>

    <input type="submit" value="Enviar datos">
</form>