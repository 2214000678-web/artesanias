<?php
session_start();
require_once 'productos.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if (!$id || !isset($productos[$id]) ||
    !$cantidad || $cantidad < 1 || $cantidad > 99) {
    header('Location: ../index.html');
    exit;
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$actual = $_SESSION['carrito'][$id] ?? 0;
$_SESSION['carrito'][$id] = min(99, $actual + $cantidad);

header('Location: ../index.html#carrito');
exit;
