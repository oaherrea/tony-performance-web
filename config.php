<?php
// Configuración general: inicia la sesión, define la zona horaria y el manejo de errores.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Costa_Rica');

function mostrarError($error) {
    error_log($error->getMessage());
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
