<?php
// Pagos — corregir un pago ya registrado (monto, método o comprobante).
// El pago se crea junto con la membresía (admin/membresias/formulario.php);
// aquí solo se corrige si hubo un error al digitarlo.
$ruta = '../../';
require $ruta . 'config.php';
require $ruta . 'conexion.php';
require $ruta . 'includes/soloAdmin.php';
require $ruta . 'includes/funciones.php';

$id = (int) (valorGet('id') != '' ? valorGet('id') : valorPost('id'));

$stmt = $pdo->prepare('SELECT p.id, p.monto, p.metodo, p.fecha_pago, p.referencia, u.nombre AS cliente, t.nombre AS plan
                       FROM pagos p
                       JOIN membresias m ON m.id = p.membresia_id
                       JOIN clientes c ON c.id = m.cliente_id
                       JOIN usuarios u ON u.id = c.usuario_id
                       JOIN tipos_membresia t ON t.id = m.tipo_membresia_id
                       WHERE p.id = ?');
$stmt->execute([$id]);
$pago = $stmt->fetch();
if (!$pago) {
    $_SESSION['error'] = 'El pago no existe.';
    header('Location: index.php');
    exit;
}

$errores = [];
$monto      = $pago['monto'];
$metodo     = $pago['metodo'];
$referencia = (string) $pago['referencia'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto      = valorPost('monto');
    $metodo     = valorPost('metodo');
    $referencia = valorPost('referencia');

    // ---- Validaciones (las mismas que al registrar la membresía) ----
    if (!is_numeric($monto) || $monto <= 0) {
        $errores[] = 'El monto debe ser un número mayor a 0.';
    }
    if (!isset($metodosPago[$metodo])) {
        $errores[] = 'Seleccione un método de pago.';
    }
    if (strlen($referencia) > 60) {
        $errores[] = 'La referencia no puede tener más de 60 caracteres.';
    }
    if (($metodo == 'sinpe' || $metodo == 'transferencia') && $referencia == '') {
        $errores[] = 'Indique el número de comprobante para pagos por SINPE o transferencia.';
    }

    if (count($errores) == 0) {
        $stmt = $pdo->prepare('UPDATE pagos SET monto = ?, metodo = ?, referencia = ? WHERE id = ?');
        $stmt->execute([$monto, $metodo, $referencia != '' ? $referencia : null, $id]);
        $_SESSION['mensaje'] = 'Pago actualizado.';
        header('Location: index.php');
        exit;
    }
}

$tituloPagina = 'Corregir pago';
$menuActivo = 'pagos';
include $ruta . 'includes/header.php';
?>

<div class="mb-4">
    <h1 class="titulo-pagina">Corregir pago</h1>
    <p class="text-muted mb-0">
        <?= htmlspecialchars($pago['cliente']) ?> · plan <?= htmlspecialchars($pago['plan']) ?>
        · pagado el <?= fecha($pago['fecha_pago']) ?>
    </p>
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

                <form method="POST" action="editar.php?id=<?= (int) $pago['id'] ?>" class="needs-validation" novalidate>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-4">
                            <label for="monto" class="form-label">Monto cobrado (₡) *</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" id="monto" name="monto"
                                value="<?= htmlspecialchars($monto) ?>" required>
                        </div>
                        <div class="col-sm-4">
                            <label for="metodo" class="form-label">Método de pago</label>
                            <select class="form-select" id="metodo" name="metodo">
                                <?php foreach ($metodosPago as $clave => $texto): ?>
                                    <option value="<?= $clave ?>" <?= $metodo == $clave ? 'selected' : '' ?>><?= $texto ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label for="referencia" class="form-label">Comprobante</label>
                            <input type="text" class="form-control" id="referencia" name="referencia" maxlength="60"
                                value="<?= htmlspecialchars($referencia) ?>">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include $ruta . 'includes/footer.php'; ?>
