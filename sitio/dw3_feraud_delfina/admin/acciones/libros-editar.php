<?php

use App\Autenticacion\Autenticacion;
use App\Modelos\Autor;
use App\Modelos\Genero;
use App\Modelos\Libro;

require_once __DIR__ . '/../../bootstrap/init.php';
$autenticacion = new Autenticacion;
if (!$autenticacion->estaAutenticado() || !$autenticacion->getUsuario()->esAdmin()) {
    $_SESSION['mensajeFeedback'] = "Para ingresar a esta sección es necesario iniciar sesión como administrador.";
    header("Location: ../index.php");
    exit;
}

$libro_id = $_GET['id'];
$isbn = $_POST['isbn'];
$titulo = $_POST['titulo'];
$imagen = $_FILES['imagen'];
$sinopsis = $_POST['sinopsis'];
$precio = $_POST['precio'];
$anio_publicacion = $_POST['anio_publicacion'];
$editorial = $_POST['editorial'];
$formato = $_POST['formato'];
$generosSeleccionados = [];
$valoresGeneros = $_POST['generos'] ?? [];

foreach ($valoresGeneros as $valor) {
    $valor = trim($valor);
    if ($valor === '') continue;

    if (is_numeric($valor)) {
        $generosSeleccionados[] = (int) $valor;
        continue;
    }

    $genero = (new Genero)->buscarGeneroPorNombre($valor)
        ?? (new Genero)->agregarGenero(['genero' => $valor]);

    if ($genero) {
        $generosSeleccionados[] = $genero->getGeneroId();
    }
}

$valorAutor = trim($_POST['autor_id']);

if (is_numeric($valorAutor)) {
    $autor_id = (int)$valorAutor;
} else {
    $partes = explode(' ', $valorAutor, 2);
    $nombre = $partes[0] ?? '';
    $apellido = $partes[1] ?? '';

    $autor = (new Autor)->porNombreCompleto($nombre, $apellido);

    if (!$autor) {
        $autor = (new Autor)->agregarAutor([
            'nombre' => $nombre,
            'apellido' => $apellido
        ]);
    }

    $autor_id = $autor->getAutorId();
}

$libro = (new Libro)->obtenerPorId($libro_id);

$errores = [];

if (empty($isbn)) {
    $errores['isbn'] = "El ISBN no puede estar vacío";
} elseif (preg_match('/\s/', $isbn)) {
    $errores['isbn'] = "El ISBN no debe contener espacios.";
} elseif (strlen($isbn) !== 13) {
    $errores['isbn'] = "El ISBN debe tener exactamente 13 caracteres.";
}

if (empty($titulo)) {
    $errores['titulo'] = "El título debe tener al menos un caracter";
}

if (empty($sinopsis)) {
    $errores['sinopsis'] = "La sinopsis no puede estar vacía";
}

if (empty($precio)) {
    $errores['precio'] = "El precio debe tener un valor";
}

if (empty($anio_publicacion)) {
    $errores['anio_publicacion'] = "El año debe tener un valor";
}

if (empty($editorial)) {
    $errores['editorial'] = "La editorial no puede estar vacía";
}

if (empty($valorAutor)) {
    $errores['autor_id'] = "Debés seleccionar o agregar un autor";
}

if (empty($generosSeleccionados)) {
    $errores['generos'] = "Debés seleccionar al menos un género.";
}

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    $_SESSION['datos_viejos'] = $_POST;
    header('Location: ../index.php?seccion=libros-editar&id=' . $libro_id);
    exit;
}

if (!empty($imagen['tmp_name'])) {
    $nombreImagen = date('YmdHis') . "_" . $imagen['name'];

    if (!move_uploaded_file($imagen['tmp_name'], imgPath($nombreImagen))) {
        $_SESSION['mensajeFeedback'] = "Ocurrió un error inesperado al subir la imagen. El libro '<b>" . $titulo . "</b>' no pudo ser editado.";
        $_SESSION['mensajeTipo'] = "danger";
        $_SESSION['errores'] = $errores;
        $_SESSION['datos_viejos'] = $_POST;
        header("Location: ../index.php?seccion=libros-editar&id=" . $libro_id);
        exit;
    }
}

try {
    (new Libro)->editar($libro_id, [
        'isbn' => $isbn,
        'titulo' => $titulo,
        'autor_fk' => $autor_id,
        'imagen' => $nombreImagen ?? $libro->getImagen(),
        'sinopsis' => $sinopsis,
        'precio' => $precio,
        'anio_publicacion' => $anio_publicacion,
        'editorial' => $editorial,
        'formato' => $formato
    ]);

    if (
        isset($nombreImagen) &&
        $libro->getImagen() !== null &&
        file_exists(__DIR__ . imgPath($nombreImagen) . $libro->getImagen())
    ) {
        unlink(__DIR__ . imgPath($nombreImagen) . $libro->getImagen());
    }

    $libro->actualizarGeneros($libro_id, $generosSeleccionados);

    $_SESSION['mensajeFeedback'] = "El libro '<b>" . $titulo . "</b>' se editó con éxito.";
    $_SESSION['mensajeTipo'] = "success";

    header('Location: ../index.php?seccion=libros');
    exit;
} catch (\Throwable $th) {
    $_SESSION['mensajeFeedback'] = "Hay campos vacíos o incorrectos. El libro '<b>" . $titulo . "</b>' no pudo ser editado.";
    $_SESSION['mensajeTipo'] = "danger";
    $_SESSION['datos_viejos'] = $_POST;
    header('Location: ../index.php?seccion=libros-editar&id=' . $libro_id);
    exit;
}
