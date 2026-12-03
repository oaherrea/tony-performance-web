<?php
// Cabecera común de todas las páginas (como en TechBooks).
// Cada página define antes:
//   $ruta         -> cómo llegar a la raíz ("", "../" o "../../")
//   $tituloPagina -> título de la pestaña
//   $menuActivo   -> opción del menú que se resalta
if (!isset($ruta)) {
    $ruta = '';
}
if (!isset($tituloPagina)) {
    $tituloPagina = 'Tony Performance Center';
}
if (!isset($menuActivo)) {
    $menuActivo = '';
}

$rolActual = $_SESSION['rol'] ?? '';

// Opciones del menú según el rol: clave => [texto, página]
$menu = [];
if ($rolActual == 'administrador') {
    $menu = [
        'dashboard'  => ['Inicio',      'admin/index.php'],
        'clientes'   => ['Clientes',    'admin/clientes/index.php'],
        'membresias' => ['Membresías',  'admin/membresias/index.php'],
        'pagos'      => ['Pagos',       'admin/pagos/index.php'],
        'tipos'      => ['Planes',      'admin/tipos/index.php'],
        'ejercicios' => ['Ejercicios',  'admin/ejercicios/index.php'],
        'rutinas'    => ['Rutinas',     'admin/rutinas/index.php'],
        'usuarios'   => ['Usuarios',    'admin/usuarios/index.php']
    ];
} elseif ($rolActual == 'cliente') {
    $menu = [
        'inicio'     => ['Inicio',       'cliente/index.php'],
        'membresia'  => ['Mi membresía', 'cliente/membresia.php'],
        'pagos'      => ['Mis pagos',    'cliente/pagos.php'],
        'rutinas'    => ['Mis rutinas',  'cliente/rutinas.php']
    ];
} else {
    // Visitante (sin iniciar sesión): sin opciones de menú, solo el botón "Iniciar sesión".
    // La página principal ya muestra los planes y el logo lleva al inicio.
    $menu = [];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina) ?> | Tony Performance Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
          crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $ruta ?>css/estilos.css">
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark barra-principal">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= $ruta . 'index.php' ?>">
                <span class="marca-icono">TONY</span> <span class="marca-sub">PERFORMANCE CENTER</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto ms-lg-4">
                    <?php foreach ($menu as $clave => $opcion): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $menuActivo == $clave ? 'active' : '' ?>"
                                href="<?= $ruta . $opcion[1] ?>"><?= $opcion[0] ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($rolActual != ''): ?>
                    <!-- Al pulsar el nombre se abre un pequeño menú con la opción de cambiar la contraseña -->
                    <div class="dropdown ms-lg-3 me-3">
                        <a class="nav-link dropdown-toggle px-0 text-light" href="#" role="button" data-bs-toggle="dropdown">
                            <?= htmlspecialchars($_SESSION['nombre']) ?>
                            <small class="text-secondary d-none d-xxl-inline">(<?= htmlspecialchars($rolActual) ?>)</small>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= $ruta ?>cambiarClave.php">Cambiar contraseña</a></li>
                        </ul>
                    </div>
                    <a class="btn btn-outline-light btn-sm" href="<?= $ruta ?>logout.php">Salir</a>
                <?php else: ?>
                    <a class="btn btn-primary btn-sm" href="<?= $ruta ?>login.php">Iniciar sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        <?php
        // Avisos de una sola vez (se guardan en la sesión antes de redirigir)
        if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['mensaje']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php
            unset($_SESSION['mensaje']);
        endif;
        if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php
            unset($_SESSION['error']);
        endif;
        ?>
