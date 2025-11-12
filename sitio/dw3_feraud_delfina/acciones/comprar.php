<?php

use App\Autenticacion\Autenticacion;
use App\Modelos\Carrito;

require_once __DIR__ . '/../bootstrap/init.php';

$auth = new Autenticacion();
if (!$auth->estaAutenticado()) {
    $_SESSION['mensajeFeedback'] = "Debés iniciar sesión para completar la compra.";
    header("Location: ../index.php?seccion=iniciar-sesion");
    exit;
}

$usuario_id = $auth->getUsuario()->getUsuarioId();
$carrito_key = 'carrito_' . $usuario_id;
$carrito = $_SESSION[$carrito_key] ?? [];

if (empty($carrito)) {
    $_SESSION['mensajeFeedback'] = "Tu carrito está vacío.";
    header("Location: ../index.php?seccion=carrito");
    exit;
}

try {
    $carritoObj = new Carrito();
    $carritoObj->guardarCarrito($usuario_id, $carrito);

    unset($_SESSION[$carrito_key]);

    $_SESSION['mensajeFeedback'] = "¡Compra realizada con éxito!";
    header("Location: ../index.php?seccion=carrito");
    exit;
} catch (Throwable $e) {
    $_SESSION['mensajeFeedback'] = "Ocurrió un error al procesar la compra.";
    $_SESSION['mensajeTipo'] = "danger";
    header("Location: ../index.php?seccion=carrito");
    exit;
}
