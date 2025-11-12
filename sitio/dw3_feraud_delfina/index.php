<?php

use App\Autenticacion\Autenticacion;

require_once __DIR__ . '/bootstrap/init.php';

$listaRutas = [
    'home' => [
        'titulo' => 'Bookerly',
    ],
    'listado' => [
        'titulo' => 'Libros',
    ],
    'detalle' => [
        'titulo' => 'Detalle',
    ],
    'contacto' => [
        'titulo' => 'Contacto',
    ],
    'registrar-usuario' => [
        'titulo' => 'Registrar usuario'
    ],
    'iniciar-sesion' => [
        'titulo' => 'Iniciar sesión'
    ],
    'perfil' => [
        'titulo' => 'Mi perfil',
    ],
    'carrito' => [
        'titulo' => 'Carrito de compras',
    ],
    '404' => [
        'titulo' => 'Página no encontrada',
    ],
    'procesar' => [
        'titulo' => 'Suscripcion',
    ],
];

$seccion = $_GET['seccion'] ?? 'home';

if (!isset($listaRutas[$seccion])) {
    $seccion = '404';
}

$rutaOpciones = $listaRutas[$seccion];

$autenticacion = new Autenticacion;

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
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title><?= $rutaOpciones['titulo']; ?> Club de libros</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <header>
        <nav class="navbar sticky-top navbar-expand-md text-center" data-bs-theme="dark">
            <div class="container">
                <div class="navbar-brand div-title d-flex justify-content-center align-items-center">
                    <a href="index.php?seccion=home" class="text-decoration-none px-3 fs-1 fw-bold">Bookerly</a>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#barraNavegacion" aria-controls="barraNavegacion" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="barraNavegacion">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?seccion=home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?seccion=listado">Libros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?seccion=contacto">Contacto</a>
                        </li>
                        <?php if (!$autenticacion->estaAutenticado()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?seccion=iniciar-sesion">Iniciar sesión</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?seccion=perfil">Mi perfil</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?seccion=carrito">Carrito</a></li>
                            <li class="nav-item">
                                <form action="acciones/cerrar-sesion.php" method="post" class="d-inline">
                                    <button type="submit" class="nav-link btn btn-link fw-bold">
                                        <?= $autenticacion->getUsuario()->getEmail(); ?>
                                        Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <?php
        if (isset($mensajeFeedback)):
        ?>
            <div id="mensaje-feedback" class="alert alert-<?= $mensajeTipo ?? 'success'; ?> mt-2 text-center">
                <?= $mensajeFeedback; ?>
            </div> <?php
                endif;
                    ?>
        <?php
        require __DIR__ . '/views/' . $seccion . '.php';
        ?>
    </main>
    <footer>
        <p class="mb-0">&copy; Da Vinci - 2025</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            const mensaje = document.getElementById('mensaje-feedback');
            if (mensaje && mensaje.classList.contains('alert-success')) {
                mensaje.style.display = 'none';
            }
        }, 3000);
    </script>
</body>
</html>