<?php
// Inicia la sesión antes de mostrar el HTML (igual que en TechBooks)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Zona horaria del gimnasio (las fechas de las membresías dependen de "hoy")
date_default_timezone_set('America/Costa_Rica');

// La sesión guarda:
//   $_SESSION["usuario_id"], $_SESSION["nombre"], $_SESSION["rol"]
//   $_SESSION["cliente_id"]  (solo si el rol es "cliente")
//   $_SESSION["mensaje"] / $_SESSION["error"]  (avisos que se muestran una vez)

// Manejo básico de errores: si ocurre un error inesperado (por ejemplo, la base
// de datos deja de responder) se muestra un mensaje claro en vez de la pantalla
// de errores de PHP, que podría mostrar datos internos del sistema.
function mostrarError($error) {
    error_log($error->getMessage());   // el detalle queda en el registro del servidor
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Error | Tony Performance Center</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>';
    echo '<body class="bg-light"><div class="container py-5 text-center">';
    echo '<h1 class="h3">Ocurrió un problema</h1>';
    echo '<p class="text-muted">No se pudo completar la operación. Intente de nuevo; si el problema continúa, avise al administrador.</p>';
    echo '<a href="javascript:history.back()" class="btn btn-primary">Volver</a>';
    echo '</div></body></html>';
}
set_exception_handler('mostrarError');
