<?php
// Inicio de sesión (login)
$ruta = '';
require 'config.php';
require 'conexion.php';
require 'includes/funciones.php';

// Si ya inició sesión, lo mandamos a su página de inicio
if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . paginaInicio($_SESSION['rol']));
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = valorPost('email');
    $password = $_POST['password'] ?? '';

    if ($email == '' || $password == '') {
        $error = 'Ingrese su correo y su contraseña.';
    } else {
        // Consulta preparada: el correo nunca se pega directo en el SQL
        $stmt = $pdo->prepare('SELECT id, nombre, password_hash, rol FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        // password_verify compara la clave escrita con el hash guardado en la BD
        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            session_regenerate_id(true);   // nuevo id de sesión al iniciar
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['rol']        = $usuario['rol'];

            if ($usuario['rol'] == 'cliente') {
                $stmt = $pdo->prepare('SELECT id FROM clientes WHERE usuario_id = ?');
                $stmt->execute([$usuario['id']]);
                $cliente = $stmt->fetch();
                $_SESSION['cliente_id'] = $cliente ? (int) $cliente['id'] : 0;
            }

            header('Location: ' . paginaInicio($usuario['rol']));
            exit;
        }
        // El mensaje es el mismo si el correo no existe o la clave es incorrecta
        $error = 'Correo o contraseña incorrectos.';
    }
}

$tituloPagina = 'Iniciar sesión';
include 'includes/header.php';
?>

<div class="login-caja row g-0">
    <div class="col-md-5">
        <div class="login-hero">
            <div class="logo">T</div>
            <h1>Tony Performance Center</h1>
            <p class="text-secondary">Entrena con plan. Controla tu progreso.</p>
            <!-- Dibujo decorativo: pesa rusa (kettlebell) y disco hechos con formas SVG -->
            <svg class="dibujo-login" viewBox="0 0 300 200" role="img" aria-label="Pesa rusa y disco de gimnasio">
                <ellipse cx="150" cy="184" rx="125" ry="9" fill="#000" opacity="0.35"/>
                <!-- disco -->
                <circle cx="212" cy="124" r="56" fill="#3a424d"/>
                <circle cx="212" cy="124" r="44" fill="none" stroke="#555e6b" stroke-width="3"/>
                <circle cx="212" cy="124" r="12" fill="#12151a"/>
                <path d="M170 100 A48 48 0 0 1 200 78" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" opacity="0.25"/>
                <!-- pesa rusa -->
                <path d="M62 52 Q62 22 96 22 Q130 22 130 52" fill="none" stroke="#e24a12" stroke-width="13" stroke-linecap="round"/>
                <circle cx="96" cy="112" r="58" fill="#ff5a1f"/>
                <ellipse cx="96" cy="140" rx="40" ry="26" fill="#e24a12" opacity="0.55"/>
                <path d="M58 98 A42 42 0 0 1 84 68" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" opacity="0.4"/>
            </svg>
        </div>
    </div>

    <div class="col-md-7">
        <div class="login-form">
            <h2 class="h4 fw-bold mb-1">Iniciar sesión</h2>
            <p class="text-muted">Ingrese con su cuenta de administrador o de cliente.</p>

            <?php if ($error != ''): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= htmlspecialchars($email) ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>

            <div class="cuentas-prueba mt-4">
                <strong>Cuentas de prueba</strong><br>
                Administrador: admin@tonyperformance.com / Admin123!<br>
                Cliente: cliente@tonyperformance.com / Cliente123!
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
