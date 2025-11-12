<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/../bootstrap/init.php';
$autenticacion = new Autenticacion;
if (!$autenticacion->estaAutenticado() || $autenticacion->getUsuario()->esAdmin()){
    $_SESSION['mensajeFeedback'] = "Por favor, iniciá sesión a tu cuenta para realizar compras";
    header("Location: ../index.php?seccion=iniciar-sesion'");
    exit;
}

$libro_id = $_POST['libro_id'];
$cantidad = $_POST['cantidad'];

if (empty($cantidad)) {
    $errores['cantidad'] = "La cantidad es obligatoria.";
} elseif (!filter_var($cantidad, FILTER_VALIDATE_INT) || $cantidad < 1) {
    $errores['cantidad'] = "La cantidad debe ser un número entero mayor a 0.";
}

$usuario_id = $autenticacion->getUsuario()->getUsuarioId();
$carrito_key = 'carrito_' . $usuario_id;

if (!isset($_SESSION[$carrito_key])) {
    $_SESSION[$carrito_key] = [];
}

if (isset($_SESSION[$carrito_key][$libro_id])) {
    $_SESSION[$carrito_key][$libro_id] += $cantidad;
} else {
    $_SESSION[$carrito_key][$libro_id] = $cantidad;
}

$_SESSION['mensajeFeedback'] = "Libro agregado al carrito correctamente.";
header("Location: ../index.php?seccion=detalle&id=$libro_id");
exit;