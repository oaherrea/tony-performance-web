<?php
// Funciones de apoyo: fechas, estado de la membresía, formatos y mensajes.

$metodosPago = [
    'efectivo'      => 'Efectivo',
    'tarjeta'       => 'Tarjeta (datáfono)',
    'sinpe'         => 'SINPE Móvil',
    'transferencia' => 'Transferencia'
];
$diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
$gruposMusculares = ['Pecho', 'Espalda', 'Pierna', 'Hombro', 'Brazo', 'Core', 'Cardio'];

function valorPost($campo) {
    return trim($_POST[$campo] ?? '');
}

function valorGet($campo) {
    return trim($_GET[$campo] ?? '');
}

function paginaInicio($rol) {
    if ($rol == 'administrador') {
        return 'admin/index.php';
    }
    return 'cliente/index.php';
}

function calcularFechaFin($fechaInicio, $duracionDias) {
    return date('Y-m-d', strtotime($fechaInicio . ' +' . ($duracionDias - 1) . ' days'));
}

function diasRestantes($fechaFin) {
    $hoy = strtotime(date('Y-m-d'));
    return (int) round((strtotime($fechaFin) - $hoy) / 86400);
}

function estadoMembresia($fechaInicio, $fechaFin) {
    $hoy = date('Y-m-d');
    if ($hoy < $fechaInicio) {
        return 'programada';
    }
    if ($hoy > $fechaFin) {
        return 'vencida';
    }
    return 'activa';
}

function estadoCliente($ultimaFin) {
    if ($ultimaFin == null) {
        return 'sin membresía';
    }
    $dias = diasRestantes($ultimaFin);
    if ($dias < 0) {
        return 'vencida';
    }
    if ($dias <= 7) {
        return 'por vencer';
    }
    return 'activa';
}

function claseEstado($estado) {
    if ($estado == 'activa') {
        return 'bg-success';
    }
    if ($estado == 'por vencer') {
        return 'bg-warning text-dark';
    }
    if ($estado == 'vencida') {
        return 'bg-danger';
    }
    if ($estado == 'programada') {
        return 'bg-info text-dark';
    }
    return 'bg-secondary';
}

function fecha($fecha) {
    if ($fecha == null || $fecha == '') {
        return '—';
    }
    return date('d/m/Y', strtotime($fecha));
}

function colones($monto) {
    return '₡' . number_format($monto, 0, ',', '.');
}

function fechaValida($texto) {
    $f = DateTime::createFromFormat('Y-m-d', $texto);
    return $f && $f->format('Y-m-d') == $texto;
}
