<?php

use App\Autenticacion\Autenticacion;
use App\Modelos\Carrito;

require_once __DIR__ . '/../bootstrap/init.php';

$auth = new Autenticacion();
$usuario = $auth->getUsuario();

if (!$usuario || $usuario->esAdmin()) {
    header("Location: index.php?seccion=iniciar-sesion");
    exit;
}

$usuario_id = $auth->getUsuario()->getUsuarioId();
$carrito = new Carrito();
$historial = $carrito->obtenerHistorialPorUsuario($usuario_id);
?>

<section class="mt-5">
    <h1 class="mb-3 fs-2 fw-bold text-center">Mi perfil</h1>
    <p class="text-center fs-5 fw-medium">Historial de compras</p>
    <p class="text-center"><?= $autenticacion->getUsuario()->getEmail(); ?></p>
    <?php if (empty($historial)): ?>
        <p class="text-center">No realizaste ninguna compra aún.</p>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php foreach ($historial as $compra): ?>
                    <div class="mt-4 rounded p-3">
                        <p class="fs-5 fw-bold">Compra #<?= $compra['carrito_id'] ?> - Total: $<?= $compra['total'] ?></p>
                        <ul class="list-group">
                            <?php foreach ($compra['libros'] as $item): ?>
                                <?php $libro = $item['libro']; ?>
                                <li class="list-group-item py-3">
                                    <div class="d-flex align-items-center">
                                        <img src="img/<?= htmlspecialchars($libro->getImagen()) ?>"
                                            alt="<?= htmlspecialchars($libro->getTitulo()) ?>"
                                            class="me-3 rounded shadow-sm"
                                            style="width: 80px; height: auto; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <p class="mb-1 fw-bold">
                                                <?= htmlspecialchars($libro->getTitulo()) ?>
                                            </p>
                                            <p class="mb-1 text-muted">
                                                - <?= htmlspecialchars($libro->getAutor()->getNombre()) ?> <?= htmlspecialchars($libro->getAutor()->getApellido()) ?>
                                                (x<?= $item['cantidad'] ?>)
                                            </p>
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