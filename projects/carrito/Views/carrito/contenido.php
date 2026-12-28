<div id="contenedorPedidos">
    <h2>El contenido de la cesta de la compra es:</h2>
    
    <?php if (!empty($productos)): ?>
        <table border="1">
            <tr>
                <th>Artículo</th>
                <th>Cantidad</th>
            </tr>
            <?php foreach ($productos as $producto => $cantidad): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$producto) ?></td>
                    <td><?= (int)$cantidad ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>El carrito está vacío.</p>
    <?php endif; ?>

    <p style="margin-top: 20px;">
        <a href="./"><button>Volver a añadir más productos</button></a>
    </p>
</div>