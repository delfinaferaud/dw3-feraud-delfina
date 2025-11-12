<?php

use App\Modelos\Autor;
use App\Modelos\Genero;
use App\Modelos\Libro;

$libro = (new Libro)->obtenerPorId($_GET['id']);
$autorId = (new Autor)->porId($_GET['id']);
$autores = (new Autor)->obtenerAutores();
$generos = (new Genero)->obtenerGeneros();
$generosSeleccionados = array_map(
    fn($g) => $g['genero_id'],
    (new Libro)->obtenerGeneros($libro->getLibroId())
);

if (isset($_SESSION['errores'])) {
    $errores = $_SESSION['errores'];
    unset($_SESSION['errores']);
} else {
    $errores = [];
}

if (isset($_SESSION['datos_viejos'])) {
    $datosViejos = $_SESSION['datos_viejos'];
    unset($_SESSION['datos_viejos']);
} else {
    $datosViejos = [];
}
?>

<section class="container mt-5">
    <button onclick="window.location.href='index.php?seccion=libros'" class="cart fs-6" type="button">Volver</button>
    <h1 class="mb-5 fs-1 fw-bold text-center">Editar libro</h1>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="acciones/libros-editar.php?id=<?= $libro->getLibroId(); ?>" method="post"
                enctype="multipart/form-data">

                <div class="form-row mb-3">
                    <label for="isbn" class="mb-2">ISBN</label>
                    <div class="form-text fw-medium">El ISBN debe contener exactamente 13 números.</div>
                    <input type="text" name="isbn" id="isbn" class="form-control" pattern="\d{13}" maxlength="13" minlength="13" required <?php if (isset($errores['isbn'])): ?>
                        aria-invalid="true" aria-errormessage="error-isbn" <?php endif; ?>
                        value="<?= $datosViejos['isbn'] ?? $libro->getIsbn(); ?>">

                    <?php
                    if (isset($errores['isbn'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-isbn"><?= $errores['isbn']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="titulo" class="mb-2">Título</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" <?php if (isset($errores['titulo'])): ?>
                        aria-invalid="true" aria-errormessage="error-titulo" <?php endif; ?>
                        value="<?= $datosViejos['titulo'] ?? $libro->getTitulo(); ?>">
                    <?php
                    if (isset($errores['titulo'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-titulo"><?= $errores['titulo']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="autor_id" class="mb-2">Autor</label>
                    <div class="form-text fw-medium">Seleccioná un autor de la lista o agregá uno nuevo.</div>
                    <select id="autor_id" name="autor_id" class="form-select" <?php if (isset($errores['autor_id'])): ?>
                        aria-invalid="true" aria-errormessage="error-autor" <?php endif; ?>>
                        <?php
                        $autorSeleccionado = $datosViejos['autor_id'] ?? ($libro ? $libro->getAutorFk() : '');
                        ?>
                        <?php foreach ($autores as $autor):
                            $nombre = trim($autor->getNombre());
                            $apellido = trim($autor->getApellido());
                            $valor = trim($nombre . ' ' . $apellido);

                            if ($valor === '') {
                                continue;
                            }
                        ?>
                            <option value="<?= $autor->getAutorId(); ?>"
                                <?= $autor->getAutorId() == $autorSeleccionado ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($valor); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php
                    if (isset($errores['autor_id'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-autor"><?= $errores['autor_id']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="precio">Precio</label>
                    <input type="number" name="precio" id="precio" class="form-control" min="1" required <?php if (isset($errores['precio'])): ?>
                        aria-invalid="true" aria-errormessage="error-precio" <?php endif; ?>
                        value="<?= $datosViejos['precio'] ?? $libro->getPrecio(); ?>">
                    <?php

                    if (isset($errores['precio'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-precio"><?= $errores['precio']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="anio_publicacion" class="mb-2">Año</label>
                    <input type="number" name="anio_publicacion" id="anio_publicacion" class="form-control"
                        <?php if (isset($errores['anio_publicacion'])): ?> aria-invalid="true"
                        aria-errormessage="error-anio_publicacion" <?php endif; ?>
                        value="<?= $datosViejos['anio_publicacion'] ?? $libro->getAnio(); ?>">
                    <?php

                    if (isset($errores['anio_publicacion'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-anio_publicacion"><?= $errores['anio_publicacion']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="editorial" class="mb-2">Editorial</label>
                    <input type="text" name="editorial" id="editorial" class="form-control"
                        <?php if (isset($errores['editorial'])): ?> aria-invalid="true" aria-errormessage="error-editorial"
                        <?php endif; ?> value="<?= $datosViejos['editorial'] ?? $libro->getEditorial(); ?>">
                    <?php

                    if (isset($errores['editorial'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-editorial"><?= $errores['editorial']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>


                <div class="form-row mb-3">
                    <label for="sinopsis" class="mb-2">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" class="form-control" <?php if (isset($errores['sinopsis'])): ?>
                        aria-invalid="true" aria-errormessage="error-sinopsis"
                        <?php endif; ?>><?= $datosViejos['sinopsis'] ?? $libro->getSinopsis(); ?></textarea>
                    <?php
                    if (isset($errores['sinopsis'])):
                    ?>
                        <p class="text-danger fw-medium" id="error-sinopsis"><?= $errores['sinopsis']; ?></p>
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="generos" class="mb-2">Género/s</label>
                    <div class="form-text fw-medium">Seleccioná uno o más generos de la lista o agregá nuevos.</div>
                    <select id="generos" name="generos[]" class="form-select" multiple <?php if (isset($errores['generos'])): ?>
                        aria-invalid="true" aria-errormessage="error-genero" <?php endif; ?>>

                        <?php foreach ($generos as $genero): ?>
                            <option value="<?= $genero->getGeneroId(); ?>"
                                <?= in_array($genero->getGeneroId(), $generosSeleccionados) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($genero->getGenero()); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if (isset($errores['generos'])): ?>
                        <p class="text-danger fw-medium" id="error-genero"><?= $errores['generos']; ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-row mb-3">
                    <?php
                    if ($libro->getImagen() !== null && file_exists(__DIR__ . '/../../img/' . $libro->getImagen())):
                    ?>
                        <img src="<?= '../img/' . $libro->getImagen(); ?>" alt="">
                    <?php
                    else:
                    ?>
                        Ninguna imagen seleccionada
                    <?php
                    endif;
                    ?>
                </div>

                <div class="form-row mb-3">
                    <label for="imagen">Portada</label>
                    <div class="form-text fw-medium mb-2">Opcional</div>
                    <input type="file" name="imagen" id="imagen" class="form-control">
                </div>

                <div class="mb-3 col-md-6">
                    <div class="form-check">
                        <input type="radio" id="fisico" name="formato" value="Físico" checked class="form-check-input" />
                        <label for="fisico" class="form-check-label mb-1">Físico</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" id="ebook" name="formato" value="Ebook" class="form-check-input" />
                        <label for="ebook" class="form-check-label mb-2">Ebook</label>
                    </div>
                </div>

                <button type="submit" class="cart">Publicar</button>

            </form>
        </div>
    </div>
</section>