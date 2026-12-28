<?php
    // Esto calcula automáticamente la ruta raíz de este proyecto específico
    $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<div id="contenedorCarrito">
    <div id="titulo">
        <h3>Carrito de la compra</h3>
    </div>
    <h2>Introduce los productos que deseas comprar</h2>
    <form method="POST" action="agregar" id="formularioCarrito">    
        <div>   
            <p>
                <label for="nombre">Dime el producto</label>
                <input type="text" id="nombre" name="producto[nombre]">
            </p>

            <p>
                <label for="cantidad">Cuántas unidades</label>
                <select id="cantidad" name="producto[cantidad]">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </p> 
            
        </div>

        <div>
            
            <a href="<?= $baseUrl ?>comprar"><button type="button">Comprar</button></a>
            <button type="submit">Añadir a la cesta</button>
        </div>
    </form>
    
</div>
