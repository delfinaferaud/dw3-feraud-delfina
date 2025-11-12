<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/../bootstrap/init.php';

$listaRutas = [
    'home' => [
        'titulo' => 'Panel de administración',
    ],
    'principal' => [
        'titulo' => 'Administrador',
        'requiereAutenticacion' => true,
    ],
    'libros' => [
        'titulo' => 'Administración de libros',
        'requiereAutenticacion' => true,
    ],
    'libros-publicar' => [
        'titulo' => 'Publicar nuevo libro',
        'requiereAutenticacion' => true,
    ],
    'libros-editar' => [
        'titulo' => 'Editar libro',
        'requiereAutenticacion' => true,
    ],
    'libros-eliminar' => [
        'titulo' => 'Eliminar libro',
        'requiereAutenticacion' => true,
    ],
    'usuarios' => [
        'titulo' => 'Lista de usuarios',
        'requiereAutenticacion' => true,
    ],
    'historial-usuario' => [
        'titulo' => 'Historial',
        'requiereAutenticacion' => true,
    ],
    '404' => [
        'titulo' => 'Página no encontrada',
    ]
];

$seccion = $_GET['seccion'] ?? 'home';

if (!isset($listaRutas[$seccion])) {
    $seccion = '404';
}

$rutaOpciones = $listaRutas[$seccion];

$autenticacion = new Autenticacion;

$requiereAutenticacion = $rutaOpciones['requiereAutenticacion'] ?? false;
if ($requiereAutenticacion && (!$autenticacion->estaAutenticado() || !$autenticacion->getUsuario()->esAdmin())) {
    $_SESSION['mensajeFeedback'] = "Para ingresar a esta sección es necesario iniciar sesión como administrador.";
    $_SESSION['mensajeTipo'] = "danger";
    header('Location: index.php');
    exit;
}

if (isset($_SESSION['mensajeFeedback'])) {
    $mensajeFeedback = $_SESSION['mensajeFeedback'];
    unset($_SESSION['mensajeFeedback']);
}
if (isset($_SESSION['mensajeTipo'])) {
    $mensajeTipo = $_SESSION['mensajeTipo'];
    unset($_SESSION['mensajeTipo']);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-DQvkBjpPgn7RC31MCQoOeC9TI2kdqa4+BSgNMNj8v77fdC77Kj5zpWFTJaaAoMbC" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <link rel="icon" href="../favicon.ico" type="image/x-icon">
    <title><?= $rutaOpciones['titulo']; ?> Club de libros</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <header>
        <nav class="navbar sticky-top navbar-expand-lg text-center" data-bs-theme="dark">
            <div class="container">
                <div class="navbar-brand div-title d-flex justify-content-center align-items-center">
                    <a href="index.php?seccion=<?= $autenticacion->estaAutenticado() ? 'principal' : 'home'; ?>" class="text-decoration-none px-3 fs-2">
                        Panel de administración
                    </a>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#barraNavegacion" aria-controls="barraNavegacion" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse " id="barraNavegacion">
                    <?php if ($autenticacion->estaAutenticado() && $autenticacion->getUsuario()->esAdmin()): ?>
                        <ul class="navbar-nav ms-auto d-flex align-items-center">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?seccion=principal">Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?seccion=libros">Administrar libros</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?seccion=usuarios">Usuarios registrados</a>
                            </li>
                            <li class="nav-item">
                                <form action="acciones/cerrar-sesion.php" method="post" class="d-inline">
                                    <button type="submit" class="nav-link btn btn-link fw-bold">
                                        Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <?php if (isset($mensajeFeedback)): ?>
            <div id="mensaje-feedback" class="alert alert-<?= $mensajeTipo ?? 'success'; ?> mt-2 text-center">
                <?= $mensajeFeedback; ?>
            </div>
        <?php endif; ?>
        <?php
        require __DIR__ . '/views/' . $seccion . '.php';
        ?>
    </main>

    <footer>
        <p class="mb-0">&copy; Da Vinci - 2025</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        const autorSelect = document.querySelector('#autor_id');
        if (autorSelect) {
            new TomSelect(autorSelect, {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
        }
        const generosSelect = document.querySelector('#generos');
        if (generosSelect) {
            new TomSelect(generosSelect, {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
        }
    </script>
    <script>
        setTimeout(() => {
            const mensaje = document.getElementById('mensaje-feedback');
            if (mensaje && mensaje.classList.contains('alert-success')) {
                mensaje.style.display = 'none';
            }
        }, 3000);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>