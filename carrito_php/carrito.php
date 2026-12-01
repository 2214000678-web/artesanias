<?php
// Devuelve SOLO el HTML interior de la sección #carrito.
// index.html lo carga con fetch(); las rutas (action) son relativas a index.html.
session_start();
require_once 'productos.php';

$carrito = $_SESSION['carrito'] ?? [];
$total = 0;
foreach ($carrito as $id => $cantidad) {
    if (isset($productos[$id])) {
        $total += $productos[$id]['precio'] * $cantidad;
    }
}
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
?>
<?php if (empty($carrito)): ?>
        <p class="centro">Tu carrito está vacío.</p>
<?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Importe</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
<?php foreach ($carrito as $id => $cantidad):
    if (!isset($productos[$id])) continue;
    $producto = $productos[$id];
    $importe = $producto['precio'] * $cantidad;
?>
                <tr>
                    <td><?= htmlspecialchars($producto['nombre']) ?> <small>(<?= $producto['genero'] === 'hombre' ? 'Hombre' : 'Mujer' ?>)</small></td>
                    <td>$<?= number_format($producto['precio'], 2) ?></td>
                    <td>
                        <form action="carrito_php/actualizar.php" method="post" class="inline">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="number" name="cantidad"
                                   value="<?= $cantidad ?>" min="0" max="99" required>
                            <button type="submit" class="btn-carrito">Actualizar</button>
                        </form>
                    </td>
                    <td>$<?= number_format($importe, 2) ?></td>
                    <td>
                        <form action="carrito_php/eliminar.php" method="post">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button class="btn-carrito secundario" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
        <h2 class="total">Total: $<?= number_format($total, 2) ?> MXN</h2>
        <form action="carrito_php/finalizar.php" method="post" class="centro">
            <button type="submit" class="boton boton-finalizar">Continuar / finalizar compra</button>
        </form>
<?php endif; ?>
