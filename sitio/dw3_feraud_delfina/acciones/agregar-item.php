<?php

require_once __DIR__ . '/../bootstrap/init.php';

use App\Autenticacion\Autenticacion;

$auth = new Autenticacion();

$usuario_id = $auth->getUsuario()->getUsuarioId();
$libro_id = ($_POST['libro_id']);

$carrito_key = 'carrito_' . $usuario_id;

if (!isset($_SESSION[$carrito_key])) {
    $_SESSION[$carrito_key] = [];
}

if (isset($_SESSION[$carrito_key][$libro_id])) {
    $_SESSION[$carrito_key][$libro_id]++;
} else {
    $_SESSION[$carrito_key][$libro_id] = 1;
}

$_SESSION['mensajeFeedback'] = "Cantidad actualizada.";
header("Location: ../index.php?seccion=carrito");
exit;