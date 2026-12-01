<?php
session_start();
require_once 'productos.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if (!$id || !isset($productos[$id]) ||
    $cantidad === false || $cantidad === null ||
    $cantidad < 0 || $cantidad > 99) {
    header('Location: ../index.html#carrito');
    exit;
}

if ($cantidad === 0) {
    unset($_SESSION['carrito'][$id]);
} else {
    $_SESSION['carrito'][$id] = $cantidad;
}

header('Location: ../index.html#carrito');
exit;
