<?php
// Protege las páginas del administrador (requiere que la página defina $ruta).

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . $ruta . 'login.php');
    exit;
}

if ($_SESSION['rol'] != 'administrador') {
    $_SESSION['error'] = 'No tiene permiso para entrar a esa sección.';
    header('Location: ' . $ruta . 'cliente/index.php');
    exit;
}
