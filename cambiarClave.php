<?php
// Cambiar la contraseña (la usan tanto el administrador como el cliente).
$ruta = '';
require 'config.php';
require 'conexion.php';
require 'includes/funciones.php';

// Hay que haber iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Las contraseñas no se recortan con trim(): se leen tal como se escribieron
    $actual    = $_POST['actual'] ?? '';
    $nueva     = $_POST['nueva'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    $stmt = $pdo->prepare('SELECT password_hash FROM usuarios WHERE id = ?');
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($actual, $usuario['password_hash'])) {
        $errores[] = 'La contraseña actual no es correcta.';
    }
    if (strlen($nueva) < 8) {
        $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
    }
    if ($nueva != $confirmar) {
        $errores[] = 'La confirmación no coincide con la nueva contraseña.';
    }
    if ($actual != '' && $nueva == $actual) {
        $errores[] = 'La nueva contraseña debe ser distinta de la actual.';
    }

    if (count($errores) == 0) {
        // Se guarda solo el hash, nunca la contraseña escrita
        $stmt = $pdo->prepare('UPDATE usuarios SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($nueva, PASSWORD_DEFAULT), $_SESSION['usuario_id']]);
        session_regenerate_id(true);
        $_SESSION['mensaje'] = 'Contraseña actualizada.';
        header('Location: ' . paginaInicio($_SESSION['rol']));
        exit;
    }
}

$tituloPagina = 'Cambiar contraseña';
include 'includes/header.php';
?>

<div class="mb-4">
    <h1 class="titulo-pagina">Cambiar contraseña</h1>
    <p class="text-muted mb-0">Cuenta: <?= htmlspecialchars($_SESSION['nombre']) ?></p>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="tarjeta">
            <div class="tarjeta-cuerpo">
                <?php if (count($errores) > 0): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="cambiarClave.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="actual" class="form-label">Contraseña actual *</label>
                        <input type="password" class="form-control" id="actual" name="actual" required>
                    </div>
                    <div class="mb-3">
                        <label for="nueva" class="form-label">Nueva contraseña * <small class="text-muted">(mínimo 8 caracteres)</small></label>
                        <input type="password" class="form-control" id="nueva" name="nueva" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmar" class="form-label">Confirmar nueva contraseña *</label>
                        <input type="password" class="form-control" id="confirmar" name="confirmar" minlength="8" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
                        <a href="<?= paginaInicio($_SESSION['rol']) ?>" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
