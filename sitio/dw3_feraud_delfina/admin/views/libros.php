<?php

use App\Modelos\Libro;

$libros = (new Libro)->obtenerLibrosConGeneros();
?>

<section class="container mt-5">
    <h1 class="mb-5 fs-2 fw-bold text-center">Administrar libros</h1>
    <p><a href="index.php?seccion=libros-publicar" class="cart">Publicar nuevo libro</a></p>
    <div class="table-responsive">
        <table class="table table-striped-columns table-hover align-middle">
            <thead>
                <tr>
                    <th>Portada</th>
                    <th>ISBN</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Editorial</th>
                    <th>Año</th>
                    <th>Sinopsis</th>
                    <th>Formato</th>
                    <th>Precio</th>
                    <th>Géneros</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($libros as $libro):
                    $generos = $libro->obtenerGeneros($libro->getLibroId());
                    $listaGeneros = array_column($generos, 'genero');
                    $textoGeneros = implode(', ', $listaGeneros);
                ?>
                    <tr>
                        <td><img src="<?= '../img/' . $libro->getImagen(); ?>" alt="" class="img-thumbnail"
                                style="width: 100px;"></td>
                        <td><?= htmlspecialchars($libro->getIsbn()); ?></td>
                        <td><?= htmlspecialchars($libro->getTitulo()); ?></td>
                        <td><?= $libro->getAutor()->getNombre() . ' ' . $libro->getAutor()->getApellido(); ?></td>
                        <td><?= htmlspecialchars($libro->getEditorial()); ?></td>
                        <td><?= htmlspecialchars($libro->getAnio()); ?></td>
                        <td>
                            <?php
                            $sinopsisCompleta = $libro->getSinopsis();
                            $sinopsisCorta = mb_strimwidth($sinopsisCompleta, 0, 50, '...');
                            $idModal = 'modal-sinopsis-' . $libro->getLibroId();
                            ?>
                            <span><?= htmlspecialchars($sinopsisCorta); ?></span>
                            <?php if (mb_strlen($sinopsisCompleta) > 50): ?>
                                <button
                                    class="btn btn-link p-0 ms-1 fs-6 text-decoration-none"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#<?= $idModal; ?>">
                                    Seguir leyendo
                                </button>
                                <div class="modal fade" id="<?= $idModal; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <p class="modal-title fs-5">Sinopsis completa</p>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><?= nl2br(htmlspecialchars($sinopsisCompleta)); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($libro->getFormato()); ?></td>
                        <td>$<?= htmlspecialchars($libro->getPrecio()); ?></td>
                        <td><?= htmlspecialchars($textoGeneros); ?></td>
                        <td>
                            <a href="index.php?seccion=libros-editar&id=<?= $libro->getLibroId(); ?>" class="acciones">Editar</a>
                            <a href="index.php?seccion=libros-eliminar&id=<?= $libro->getLibroId(); ?>" class="acciones">Eliminar</a>
                        </td>
                    </tr>
                <?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section>