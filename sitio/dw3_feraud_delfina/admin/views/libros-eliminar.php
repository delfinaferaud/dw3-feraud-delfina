<?php

use App\Modelos\Libro;

$libro = (new Libro)->obtenerPorId($_GET['id']);
?>

<section class="container mt-5 text-center">
    <h1 class="mb-3 fs-2 fw-bold text-center">Eliminar libro</h1>
    <p class="fs-5">¿Estás seguro/a de eliminar el libro <strong><?= htmlspecialchars($libro->getTitulo()); ?></strong>?</p>

    <div class="d-flex justify-content-center">
        <form action="acciones/libros-eliminar.php?id=<?= $libro->getLibroId(); ?>" method="post">
            <button type="submit" class="cart">Eliminar</button>
        </form>
        <div>
            <button class="cart" type="button"
                onclick="window.location.href='index.php?seccion=libros'">
                Volver al panel de administración
            </button>
        </div>
    </div>
</section>