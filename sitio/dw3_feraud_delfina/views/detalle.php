<?php

use App\Modelos\Libro;

if (isset($_SESSION['errores'])) {
    $errores = $_SESSION['errores'];
    unset($_SESSION['errores']);
} else {
    $errores = [];
}

$id = $_GET['id'];
$libro = (new Libro)->obtenerPorId($id);
if ($libro):
?>
    <section class="container mt-5">
        <h1 class="mb-3 fs-2 fw-bold text-center">
            Detalle
        </h1>
        <div class="row">
            <div class="col-md-4 col-xs-12 col-s-12 col-lg-3 text-center>">
                <img src="<?= 'img/' . $libro->getImagen(); ?>" alt="<?= htmlspecialchars($libro->getTitulo()); ?>" class="img-fluid rounded">
            </div>
            <div class="col-md-8 col-xs-12 col-s-12 col-lg-9 mb-4 fs-5">
                <p class=" fs-1 fw-bold"><?= htmlspecialchars($libro->getTitulo()); ?></p>
                <p><strong><?= htmlspecialchars($libro->getAutor()->getNombre()) . ' ' . htmlspecialchars($libro->getAutor()->getApellido()); ?></strong></p>
                <p>$<?= $libro->getPrecio(); ?></p>
                <p><?= htmlspecialchars($libro->getSinopsis()); ?></p>
                <p class="fw-light">Editorial: <?= htmlspecialchars($libro->getEditorial()); ?></p>
                <p class="fw-light">Año de publicación: <?= $libro->getAnio(); ?></p>
                <p class="fw-light">ISBN: <?= $libro->getIsbn(); ?></p>
                <p class="fw-light">Formato: <?= htmlspecialchars($libro->getFormato()); ?></p>
                <form action="acciones/agregar-carrito.php" method="post">
                    <input type="hidden" name="libro_id" value="<?= $libro->getLibroId(); ?>">
                    <input type="number" name="cantidad" value="1" min="1" step="1" required>
                    <button class="cart" type="submit">
                        Agregar
                    </button>
                </form>
                <button class="cart" type="button" onclick="window.location.href='index.php?seccion=listado'">
                    Volver al listado
                </button>
            </div>
        </div>
    </section>
<?php
else:
    require_once __DIR__ . '/404.php';
endif;
?>