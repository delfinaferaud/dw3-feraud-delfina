<?php

use App\Autenticacion\Autenticacion;
use App\Modelos\Usuario;

$auth = new Autenticacion();
$usuario = $auth->getUsuario();

$usuarioModelo = new Usuario();
$usuarios = $usuarioModelo->obtenerUsuarios();
?>

<section class="container mt-5">
    <h1 class="mb-5 fs-2 fw-bold text-center">Usuarios registrados</h1>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <ul class="list-group">
                <?php foreach ($usuarios as $u): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($u->getEmail()) ?>
                        <a href="index.php?seccion=historial-usuario&id=<?= $u->getUsuarioId() ?>" class="cart-historial fw-medium">Ver historial</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>