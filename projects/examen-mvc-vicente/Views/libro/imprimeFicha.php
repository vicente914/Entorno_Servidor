<article class="ficha">
    <img src="img/<?= e($img) ?>">
    <h3 class="titulo"><?= $libro['titulo'] ?></h3>
    <p class="autor">Por: <?= $libro['autor'] ?></p>
    <span class="genero">Genero: <?= $libro['genero'] ?></span>
</article>
<?php
// TODO (apartado 2): vista de la ficha de un libro.
// Recibe la variable $libro (objeto Libro). Solo HTML y PHP para pintar.
