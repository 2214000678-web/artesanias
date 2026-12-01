<?php
session_start();
require_once 'productos.php';

$carrito = $_SESSION['carrito'] ?? [];
$total = 0;
$lineas = [];

foreach ($carrito as $id => $cantidad) {
    if (!isset($productos[$id])) continue;
    $producto = $productos[$id];
    $importe = $producto['precio'] * $cantidad;
    $total += $importe;
    $lineas[] = [
        'nombre' => $producto['nombre'],
        'cantidad' => $cantidad,
        'importe' => $importe
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['confirmar']) && !empty($lineas)) {
    $_SESSION['carrito'] = [];
    header("Location: ../index.html?compra=exitosa");
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de compra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&family=Roboto+Serif:ital,opsz,wght@0,8..144,100..900;1,8..144,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <script>try { if (localStorage.getItem("modoOscuro") === "1") document.body.classList.add("modo-oscuro"); } catch (e) {}</script>
    <header class="encabezado">
        <h1>Artesanías Hechas a Mano</h1>
    </header>
    <main class="seccion resumen">
<?php if ($confirmado): ?>
        <h2>¡Compra registrada en esta demostración!</h2>
        <p class="centro">El carrito se ha vaciado. No se realizó ningún cobro.</p>
        <p class="centro"><a href="../index.html">Volver a la tienda</a></p>
<?php else: ?>
        <h2>Resumen de compra</h2>
<?php if (empty($lineas)): ?>
        <p class="centro">No hay productos en el carrito.</p>
<?php else: ?>
        <ul class="lista-resumen">
<?php foreach ($lineas as $linea): ?>
            <li>
                <?= htmlspecialchars($linea['nombre']) ?>
                --- <?= $linea['cantidad'] ?> pza(s):
                $<?= number_format($linea['importe'], 2) ?>
            </li>
<?php endforeach; ?>
        </ul>
        <h2 class="total">Total: $<?= number_format($total, 2) ?> MXN</h2>
        <form method="post" class="centro">
            <button type="submit" name="confirmar" value="1" class="boton boton-finalizar">
                Confirmar pedido de demostración
            </button>
        </form>
<?php endif; ?>
        <p class="centro"><a href="../index.html#carrito">Regresar al catálogo</a></p>
<?php endif; ?>
    </main>
</body>
</html>
