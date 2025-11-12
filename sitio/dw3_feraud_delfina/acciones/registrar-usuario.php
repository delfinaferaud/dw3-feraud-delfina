<?php

use App\Modelos\Usuario;

require_once __DIR__ . '/../bootstrap/init.php';

$email = $_POST['email'];
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    $_SESSION['mensajeFeedback'] = "Faltan datos obligatorios";
    $_SESSION['mensajeTipo'] = "danger";
    header('Location: ../index.php?seccion=registrar-usuario');
    exit;
}

$usuarioExistente = (new Usuario)->porEmail($email);
if ($usuarioExistente) {
    $_SESSION['mensajeFeedback'] = "Ya existe un usuario con ese email";
    $_SESSION['mensajeTipo'] = "danger";
    header('Location: ../index.php?seccion=registrar-usuario');
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    (new Usuario)->registrar([
        'email' => $email,
        'password' => $passwordHash,
        'rol_fk' => 2
    ]);
    $_SESSION['mensajeFeedback'] = "Usuario registrado con éxito.";

    header('Location: ../index.php?seccion=iniciar-sesion');
    exit;
} catch (\Throwable $th) {
    $_SESSION['mensajeFeedback'] = "Ocurrió un error al crear el usuario. Volvé a intentar.";
    $_SESSION['mensajeTipo'] = "danger";
    $_SESSION['datos_viejos'] = $_POST;
    header('Location: ../index.php?seccion=registrar-usuario');
    exit;
}
