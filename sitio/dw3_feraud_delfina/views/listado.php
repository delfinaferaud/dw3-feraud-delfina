<?php

use App\Modelos\Libro;

$libros = (new Libro)->obtenerLibrosConGeneros();
?>
<section class="mt-5">
    <h1 class="mb-5 fs-2 fw-bold text-center">Lista de libros</h1>
    <div class="container-fluid mt-5">
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 row-cols-xxl-4">
            <?php
            foreach ($libros as $libro):
            ?>
                <div class="d-flex">
                    <div class="card">
                        <article class="row g-0 h-100">
                            <div class="col-md-4 d-flex align-items-stretch">
                                <div class="mt-3">
                                    <img src="<?= 'img/' . $libro->getImagen(); ?>"
                                        alt="<?= htmlspecialchars($libro->getTitulo()); ?>" class="img-fluid rounded">
                                </div>
                            </div>
                            <div class="col-md-8 d-flex">
                                <div class="card-body w-100 mt-0">
                                    <p class="card-title"><?= htmlspecialchars($libro->getTitulo()); ?></p>
                                    <span class="card-subtitle"><?= htmlspecialchars($libro->getAutor()->getNombre()) . ' ' . htmlspecialchars($libro->getAutor()->getApellido()); ?></span>
                                    <p class="card-text mt-1">$<?= $libro->getPrecio(); ?></p>
                                    <p class="card-text mt-1"><?= htmlspecialchars($libro->getFormato()); ?></p>
                                    <button class="cart" type="button"
                                        onclick="window.location.href='index.php?seccion=detalle&id=<?= $libro->getLibroId(); ?>'">
                                        Ver más
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            <?php
            endforeach;
            ?>
        </div>
    </div>
</section>