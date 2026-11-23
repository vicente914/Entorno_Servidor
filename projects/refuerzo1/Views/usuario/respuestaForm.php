<h1>Has iniciado sesión correctamente</h1>
<h2>¡Bienvenido!</h2>
<h3>Aquí estan tus imagenes:</h3>
<?php foreach ($imagenes as $img): ?>
    <img src="img/<?= htmlspecialchars($img) ?>" alt="Imagen subida" width="150">
<?php endforeach; ?>
<a href="<?= BASE_URL ?>usuario/formulario"><button>Volver al formulario</button></a>