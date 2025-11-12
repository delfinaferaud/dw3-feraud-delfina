<?php
if (isset($_SESSION['datos_viejos'])) {
    $datosViejos = $_SESSION['datos_viejos'];
    unset($_SESSION['datos_viejos']);
} else {
    $datosViejos = [];
}
?>

<section class="container mt-5">
    <h1 class="mb-5 fs-1 fw-bold text-center">Crear nuevo usuario</h1>
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form action="acciones/registrar-usuario.php" method="post" class="text-center">
                <div class="form-row text-start">
                    <label for="email" class="fw-semibold">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= $datosViejos['email'] ?? null; ?>">
                </div>
                <div class="form-row text-start">
                    <label for="password" class="fw-semibold">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" value="<?= $datosViejos['password'] ?? null; ?>">
                </div>
                <div class="form-check form-switch text-start mt-2">
                    <label class="form-check-label ver-contraseña" for="switchCheckDefault">Ver contraseña</label>
                    <input class="form-check-input" type="checkbox" role="switch" id="switchCheckDefault" onclick="togglePassword()">
                </div>
                <script>
                    function togglePassword() {
                        const input = document.getElementById('password');
                        input.type = input.type === 'password' ? 'text' : 'password';
                    }
                </script>
                <button type="submit" class="cart ingresar mt-4 mx-auto d-block">Crear cuenta</button>
            </form>
        </div>
    </div>
</section>