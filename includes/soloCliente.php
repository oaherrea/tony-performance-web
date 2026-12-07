<?php
// Protege el portal del cliente y obtiene el cliente_id desde la sesión.

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . $ruta . 'login.php');
    exit;
}

if ($_SESSION['rol'] != 'cliente' || !isset($_SESSION['cliente_id'])) {
    $_SESSION['error'] = 'Esta sección es solo para clientes.';
    header('Location: ' . $ruta . 'admin/index.php');
    exit;
}

$clienteId = (int) $_SESSION['cliente_id'];
