<?php

require_once __DIR__ . '/../bootstrap/init.php';

use App\Autenticacion\Autenticacion;

$auth = new Autenticacion();

$usuario_id = $auth->getUsuario()->getUsuarioId();
$libro_id = ($_POST['libro_id']);

if (!$libro_id) {
    $_SESSION['mensajeFeedback'] = "ID de libro inválido.";
    header("Location: ../index.php?seccion=carrito");
    exit;
}

$carrito_key = 'carrito_' . $usuario_id;

if (isset($_SESSION[$carrito_key][$libro_id])) {
    unset($_SESSION[$carrito_key][$libro_id]);
    $_SESSION['mensajeFeedback'] = "Libro eliminado del carrito.";
} else {
    $_SESSION['mensajeFeedback'] = "El libro no estaba en tu carrito.";
}

header("Location: ../index.php?seccion=carrito");
exit;
