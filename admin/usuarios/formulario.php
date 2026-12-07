<?php
// Usuarios: crea y edita cuentas (de un cliente solo permite cambiar correo y contraseña).
$ruta = '../../';
require $ruta . 'config.php';
require $ruta . 'conexion.php';
require $ruta . 'includes/soloAdmin.php';
require $ruta . 'includes/funciones.php';

$id = (int) ($_GET['id'] ?? 0);
$errores = [];
$datos = ['nombre' => '', 'email' => ''];
$esCliente = false;
$clienteId = 0;

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT u.nombre, u.email, u.rol, c.id AS cliente_id
                           FROM usuarios u
                           LEFT JOIN clientes c ON c.usuario_id = u.id
                           WHERE u.id = ?');
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();
    if (!$usuario) {
        $_SESSION['error'] = 'El usuario no existe.';
        header('Location: index.php');
        exit;
    }
    $esCliente = $usuario['rol'] == 'cliente';
    $clienteId = (int) $usuario['cliente_id'];
    $datos['nombre'] = $usuario['nombre'];
    $datos['email']  = $usuario['email'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$esCliente) {
        $datos['nombre'] = valorPost('nombre');
    }
    $datos['email']  = valorPost('email');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$esCliente && ($datos['nombre'] == '' || strlen($datos['nombre']) > 100)) {
        $errores[] = 'El nombre es obligatorio (máximo 100 caracteres).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingrese un correo electrónico válido.';
    }
    if ($id == 0 || $password != '') {
        if (strlen($password) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        if ($password != $password2) {
            $errores[] = 'Las contraseñas no coinciden.';
        }
    }

    if (count($errores) == 0) {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ?');
        $stmt->execute([$datos['email'], $id]);
        if ($stmt->fetch()) {
            $errores[] = 'Ya existe un usuario con ese correo.';
        }
    }

    if (count($errores) == 0) {
        if ($id == 0) {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, 'administrador')");
            $stmt->execute([$datos['nombre'], $datos['email'], password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['mensaje'] = 'Administrador creado correctamente.';
        } else {
            if ($password != '') {
                $stmt = $pdo->prepare('UPDATE usuarios SET nombre = ?, email = ?, password_hash = ? WHERE id = ?');
                $stmt->execute([$datos['nombre'], $datos['email'], password_hash($password, PASSWORD_DEFAULT), $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?');
                $stmt->execute([$datos['nombre'], $datos['email'], $id]);
            }
            if ($id == $_SESSION['usuario_id']) {
                $_SESSION['nombre'] = $datos['nombre'];
            }
            $_SESSION['mensaje'] = 'Usuario actualizado correctamente.';
        }
        header('Location: index.php');
        exit;
    }
}

$tituloPagina = $id == 0 ? 'Nuevo administrador' : ($esCliente ? 'Editar cuenta del cliente' : 'Editar administrador');
$menuActivo = 'usuarios';
include $ruta . 'includes/header.php';
?>

<div class="mb-4">
    <h1 class="titulo-pagina"><?= $tituloPagina ?></h1>
    <p class="text-muted mb-0">Rol asignado: <?= $esCliente ? 'cliente' : 'administrador' ?></p>
</div>

<div class="row">
    <div class="col-lg-7">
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

                <form method="POST" action="formulario.php<?= $id > 0 ? '?id=' . $id : '' ?>" class="needs-validation" novalidate>
                    <?php if ($esCliente): ?>
                        <div class="mb-3">
                            <label class="form-label">Cliente</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($datos['nombre']) ?>" disabled>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre completo *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100"
                                value="<?= htmlspecialchars($datos['nombre']) ?>" required>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico *</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="120"
                            value="<?= htmlspecialchars($datos['email']) ?>" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="password" class="form-label">Contraseña <?= $id == 0 ? '*' : '' ?></label>
                            <input type="password" class="form-control" id="password" name="password" <?= $id == 0 ? 'required' : '' ?>>
                            <div class="form-text">
                                <?= $id > 0 ? 'Déjela vacía para conservar la actual. ' : '' ?>Mínimo 8 caracteres.
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="password2" class="form-label">Repetir contraseña</label>
                            <input type="password" class="form-control" id="password2" name="password2">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include $ruta . 'includes/footer.php'; ?>
