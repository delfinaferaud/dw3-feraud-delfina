<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/../../bootstrap/init.php';

$autenticacion = new Autenticacion;
$autenticacion->cerrarSesion();

$_SESSION['mensajeFeedback'] = "Sesión cerrada con éxito.";
header("Location: ../index.php");
exit;
