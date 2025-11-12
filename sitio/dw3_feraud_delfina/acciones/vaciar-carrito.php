<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/../bootstrap/init.php';

$autenticacion = new Autenticacion();

$usuario_id = $autenticacion->getUsuario()->getUsuarioId();
$carrito_key = 'carrito_' . $usuario_id;

unset($_SESSION[$carrito_key]);

$_SESSION['mensajeFeedback'] = "Carrito vaciado correctamente.";
header("Location: ../index.php?seccion=carrito");
exit;
