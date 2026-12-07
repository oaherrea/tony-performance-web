<?php
// Consulta los planes de membresía para la página principal.
$consulta = $pdo->query('SELECT id, nombre, descripcion, duracion_dias, precio FROM tipos_membresia ORDER BY precio');
$planes = $consulta->fetchAll();
