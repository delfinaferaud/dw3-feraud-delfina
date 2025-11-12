<?php

use App\Autenticacion\Autenticacion;
use App\Modelos\Libro;

$auth = new Autenticacion();
$usuario = $auth->getUsuario();

if (!$usuario || $usuario->esAdmin()) {
    header("Location: index.php?seccion=iniciar-sesion");
    exit;
}

$usuario_id = $auth->getUsuario()->getUsuarioId();

$carrito_key = 'carrito_' . $usuario_id;
$carrito = $_SESSION[$carrito_key] ?? [];
$total = 0;
$libroObj = new Libro();
?>

<section class="mt-5">
    <h1 class="mb-5 fs-2 fw-bold text-center">Carrito de compras</h1>
    <?php if (empty($carrito)): ?>
        <p>Tu carrito está vacío.</p>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <ul class="list-group">
                    <?php foreach ($carrito as $libroId => $cantidad): ?>
                        <?php
                        $libro = $libroObj->obtenerPorId($libroId);
                        if (!$libro) continue;
                        $subtotal = $libro->getPrecio() * $cantidad;
                        $total += $subtotal;
                        ?>
                        <li class="list-group-item py-3">
                            <div class="d-flex align-items-center">
                                <img src="img/<?= htmlspecialchars($libro->getImagen()) ?>"
                                    alt="<?= htmlspecialchars($libro->getTitulo()) ?>"
                                    class="me-3 rounded shadow-sm"
                                    style="width: 80px; height: auto; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-bold">
                                        <a href="index.php?seccion=detalle&id=<?= $libroId ?>"
                                            class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($libro->getTitulo()) ?>
                                        </a>
                                    </p>
                                    <p class="mb-1 text-muted">
                                        <?= htmlspecialchars($libro->getAutor()->getNombre()) . ' ' . htmlspecialchars($libro->getAutor()->getApellido()) ?>
                                    </p>
                                    <p class="mb-0">Cantidad: <strong><?= $cantidad ?></strong> | Subtotal: <strong>$<?= $subtotal ?></strong></p>
                                </div>
                                <div class="d-flex align-items-center me-4">
                                    <form action="acciones/agregar-item.php" method="post" class="me-1">
                                        <input type="hidden" name="libro_id" value="<?= $libroId ?>">
                                        <button type="submit" class="btn btn-md btn-success fw-bold">+</button>
                                    </form>
                                    <form action="acciones/reducir-cantidad.php" method="post" class="mx-1">
                                        <input type="hidden" name="libro_id" value="<?= $libroId ?>">
                                        <button type="submit" class="btn btn-md btn-warning fw-bold">-</button>
                                    </form>
                                    <form action="acciones/eliminar-cantidad.php" method="post" class="ms-1">
                                        <input type="hidden" name="libro_id" value="<?= $libroId ?>">
                                        <button type="submit" class="btn btn-md btn-danger fw-bold">x</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-4 fw-bold text-center fs-4">Total: $<?= $total ?></p>

                <form action="acciones/comprar.php" method="post" class="text-center">
                    <button type="submit" class="cart fw-medium">Confirmar compra</button>
                </form>
                <form action="acciones/vaciar-carrito.php" method="post" class="text-center">
                    <button type="submit" class="btn btn-sm btn-outline-danger fw-medium mt-2 fs-5 mb-5">Vaciar carrito</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>