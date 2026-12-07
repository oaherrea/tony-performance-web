<?php
// Rutinas: elimina una rutina (solo se acepta por POST).
$ruta = '../../';
require $ruta . 'config.php';
require $ruta . 'conexion.php';
require $ruta . 'includes/soloAdmin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    $stmt = $pdo->prepare('DELETE FROM rutinas WHERE id = ?');
    $stmt->execute([$id]);

    $_SESSION['mensaje'] = 'Rutina eliminada.';
}

header('Location: index.php');
exit;
