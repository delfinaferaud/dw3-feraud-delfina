<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/../../bootstrap/init.php';

$email = $_POST['email'];
$password = $_POST['password'];

$auth = new Autenticacion;

if (!$auth->intentar($email, $password)) {
    $_SESSION['mensajeFeedback'] = 'Credenciales incorrectas, intente de nuevo';
    $_SESSION['mensajeTipo'] = "danger";
    $_SESSION['datos_viejos'] = $_POST;
    header('Location: ../index.php');
    exit;
}

$_SESSION['mensajeFeedback'] = "Sesión iniciada con éxito";
header('Location: ../index.php?seccion=principal');
exit;
