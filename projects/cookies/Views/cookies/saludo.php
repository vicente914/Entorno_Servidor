<h1>Cookie "saludo"</h1>

<?php if ($recibida === null): ?>
    <p>El navegador no me ha enviado ninguna cookie "saludo".</p>
<?php else: ?>
    <p>El navegador me ha enviado: <?= htmlspecialchars($recibida) ?></p>
<?php endif; ?>