<?php

use App\Autenticacion\Autenticacion;
use App\Modelos\Libro;

require_once __DIR__ . '/../../bootstrap/init.php';

$autenticacion = new Autenticacion;
if (!$autenticacion->estaAutenticado() || !$autenticacion->getUsuario()->esAdmin()) {
    $_SESSION['mensajeFeedback'] = "Para ingresar a esta sección es necesario iniciar sesión como administrador.";
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'];

$libro = (new Libro)->obtenerPorId($id);

try {
    $nombreImagen = $libro->getImagen();

    (new Libro)->eliminar($id);

    $rutaImagen = imgPath() . $nombreImagen;

    if ($nombreImagen !== null && file_exists($rutaImagen)) {
        unlink($rutaImagen);
    }

    $_SESSION['mensajeFeedback'] = 'El libro <b>' . $libro->getTitulo() . "</b> ha sido eliminado correctamente.";
} catch (\Throwable $th) {
    $_SESSION['mensajeFeedback'] = 'Error al eliminar el libro';
}

header('Location: ../index.php?seccion=libros');
exit;
