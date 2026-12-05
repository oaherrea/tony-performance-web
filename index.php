<?php
// Página principal pública: se puede ver sin iniciar sesión.
$ruta = '';
require 'config.php';
require 'conexion.php';
require 'includes/funciones.php';
require 'datos/planes.php';

$tituloPagina = 'Inicio';
$menuActivo = 'inicio';
include 'includes/header.php';
?>

<section class="portada-inicio mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1>Entrena con plan.<br>Controla tu progreso.</h1>
            <p class="lead">Consulta tu membresía, tus pagos y tus rutinas de entrenamiento en Tony Performance Center.</p>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <a href="<?= paginaInicio($_SESSION['rol']) ?>" class="btn btn-primary btn-lg">Ir a mi panel</a>
            <?php endif; ?>
        </div>
        <div class="col-lg-5 text-center">
            <!-- Dibujo decorativo: una mancuerna hecha con formas SVG -->
            <svg class="dibujo-pesas" viewBox="0 0 400 220" role="img" aria-label="Mancuerna de gimnasio">
                <ellipse cx="200" cy="196" rx="150" ry="10" fill="#000" opacity="0.35"/>
                <g transform="rotate(-12 200 110)">
                    <!-- barra central con agarre -->
                    <rect x="95" y="102" width="210" height="16" rx="6" fill="#8b95a3"/>
                    <rect x="150" y="98" width="100" height="24" rx="6" fill="#3a424d"/>
                    <g stroke="#555e6b" stroke-width="2">
                        <line x1="162" y1="100" x2="162" y2="120"/><line x1="174" y1="100" x2="174" y2="120"/>
                        <line x1="186" y1="100" x2="186" y2="120"/><line x1="198" y1="100" x2="198" y2="120"/>
                        <line x1="210" y1="100" x2="210" y2="120"/><line x1="222" y1="100" x2="222" y2="120"/>
                        <line x1="234" y1="100" x2="234" y2="120"/>
                    </g>
                    <!-- discos izquierdos -->
                    <rect x="108" y="48" width="26" height="124" rx="8" fill="#ff5a1f"/>
                    <rect x="78" y="64" width="24" height="92" rx="8" fill="#e24a12"/>
                    <rect x="54" y="80" width="18" height="60" rx="6" fill="#c63e0c"/>
                    <!-- discos derechos -->
                    <rect x="266" y="48" width="26" height="124" rx="8" fill="#ff5a1f"/>
                    <rect x="298" y="64" width="24" height="92" rx="8" fill="#e24a12"/>
                    <rect x="328" y="80" width="18" height="60" rx="6" fill="#c63e0c"/>
                    <!-- brillo -->
                    <rect x="113" y="56" width="5" height="108" rx="2.5" fill="#fff" opacity="0.28"/>
                    <rect x="271" y="56" width="5" height="108" rx="2.5" fill="#fff" opacity="0.28"/>
                </g>
            </svg>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="tarjeta h-100">
                <div class="tarjeta-cuerpo">
                    <h2 class="h5 fw-bold">Membresías</h2>
                    <p class="text-muted mb-0">Cada cliente ve cuándo empieza y cuándo termina su membresía y si está vigente, por vencer o vencida.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tarjeta h-100">
                <div class="tarjeta-cuerpo">
                    <h2 class="h5 fw-bold">Pagos</h2>
                    <p class="text-muted mb-0">Cada pago queda registrado con su fecha, monto y método, y el cliente puede consultarlos.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tarjeta h-100">
                <div class="tarjeta-cuerpo">
                    <h2 class="h5 fw-bold">Rutinas</h2>
                    <p class="text-muted mb-0">El entrenador asigna rutinas por día de la semana y el cliente las consulta desde su portal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="planes" class="mb-4">
    <h2 class="titulo-pagina mb-3">Nuestros planes</h2>
    <div class="row g-3">
        <?php foreach ($planes as $plan): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="tarjeta h-100">
                    <div class="tarjeta-cuerpo">
                        <h3 class="h5 fw-bold"><?= htmlspecialchars($plan['nombre']) ?></h3>
                        <p class="text-muted"><?= htmlspecialchars($plan['descripcion']) ?></p>
                        <div class="precio-plan"><?= colones($plan['precio']) ?></div>
                        <div class="small text-muted"><?= (int) $plan['duracion_dias'] ?> días de acceso</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (count($planes) == 0): ?>
            <div class="col-12"><div class="alert alert-info">Aún no hay planes registrados.</div></div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
