<?php

require_once __DIR__ . '/../bootstrap/init.php';

use App\Autenticacion\Autenticacion;

$auth = new Autenticacion();

$usuario_id = $auth->getUsuario()->getUsuarioId();
$libro_id = ($_POST['libro_id']);

$carrito_key = 'carrito_' . $usuario_id;

if (isset($_SESSION[$carrito_key][$libro_id])) {
    $_SESSION[$carrito_key][$libro_id]--;

    if ($_SESSION[$carrito_key][$libro_id] <= 0) {
        unset($_SESSION[$carrito_key][$libro_id]);
        $_SESSION['mensajeFeedback'] = "Libro eliminado del carrito.";
    } else {
        $_SESSION['mensajeFeedback'] = "Cantidad actualizada.";
    }
} else {
    $_SESSION['mensajeFeedback'] = "El libro no estaba en el carrito.";
}

header("Location: ../index.php?seccion=carrito");
exit;
