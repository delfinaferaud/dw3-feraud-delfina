<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/../bootstrap/init.php';

$email = $_POST['email'];
$password = $_POST['password'];

$auth = new Autenticacion;

if ($auth->intentar($email, $password)) {
    $usuario = $auth->getUsuario(); 
    if ($usuario->esAdmin()) {
        session_destroy();
        session_start();

        $_SESSION['mensajeFeedback'] = 'El usuario administrador no puede iniciar sesión como cliente.';
        $_SESSION['mensajeTipo'] = "danger";
        header('Location: ../index.php?seccion=iniciar-sesion');
        exit;
    }

    $_SESSION['usuario_id'] = $usuario->getUsuarioId();
    $usuario_id = $usuario->getUsuarioId();
    
    if (!isset($_SESSION['carrito_' . $usuario_id])) {
        $_SESSION['carrito_' . $usuario_id] = [];
    }
    $_SESSION['mensajeFeedback'] = "Sesión iniciada con éxito";
    header('Location: ../index.php?seccion=home');
    exit;
} else {
    $_SESSION['mensajeFeedback'] = 'Credenciales incorrectas, intente de nuevo';
    $_SESSION['mensajeTipo'] = "danger";
    $_SESSION['datos_viejos'] = $_POST;
    header('Location: ../index.php?seccion=iniciar-sesion');
    exit;
}
