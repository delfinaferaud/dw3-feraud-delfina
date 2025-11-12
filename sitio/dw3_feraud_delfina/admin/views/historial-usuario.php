<?php

use App\Modelos\Carrito;
use App\Modelos\Usuario;

$usuario_id = ($_GET['id']);
if (!$usuario_id) {
    header('Location: index.php?seccion=usuarios');
    exit;
}

$usuarioModelo = new Usuario();
$usuario = $usuarioModelo->porId($usuario_id);

$carritoModelo = new Carrito();
$historial = $carritoModelo->obtenerHistorialPorUsuario($usuario_id);
?>

<section class="mt-5">
    <h1 class="mb-3 fs-2 fw-bold text-center">Historial</h1>
    <p class="fs-5 text-center fw-medium"><?= htmlspecialchars($usuario->getEmail()) ?></p>

    <?php if (empty($historial)): ?>
        <p>No hay compras registradas.</p>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php foreach ($historial as $compra): ?>

                    <div class="mt-4 rounded p-3">
                        <p class="fs-5 fw-bold">Total: $<?= $compra['total'] ?></p>
                        <ul class="list-group">
                            <?php foreach ($compra['libros'] as $item): ?>
                                <?php $libro = $item['libro']; ?>
                                <li class="list-group-item py-3">
                                    <div class="d-flex align-items-center">
                                        <img src="../img/<?= htmlspecialchars($libro->getImagen()) ?>"
                                            alt="<?= htmlspecialchars($libro->getTitulo()) ?>"
                                            class="me-3 rounded shadow-sm"
                                            style="width: 80px; height: auto; object-fit: cover;">

                                        <div class="flex-grow-1">
                                            <span class="mb-1 fw-bold">
                                                <?= htmlspecialchars($libro->getTitulo()) ?>
                                            </span>
                                            <span class="mb-1 text-muted">
                                                - <?= htmlspecialchars($libro->getAutor()->getNombre()) ?> <?= htmlspecialchars($libro->getAutor()->getApellido()) ?>
                                                (x<?= $item['cantidad'] ?>)
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>

                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>