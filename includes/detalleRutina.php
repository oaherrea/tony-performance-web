<?php
// Muestra una rutina por días (la usan el administrador y el cliente).
?>
<?php if (count($detalle) == 0): ?>
    <div class="alert alert-info">Esta rutina todavía no tiene ejercicios.</div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($diasSemana as $dia):
        $delDia = [];
        foreach ($detalle as $linea) {
            if ($linea['dia'] == $dia) {
                $delDia[] = $linea;
            }
        }
        if (count($delDia) == 0) {
            continue;
        }
    ?>
        <div class="col-md-6 col-xl-4">
            <div class="tarjeta h-100">
                <div class="tarjeta-cuerpo">
                    <div class="dia-titulo mb-3"><?= $dia ?></div>
                    <?php foreach ($delDia as $linea): ?>
                        <div class="fila-ejercicio">
                            <div class="fw-bold"><?= htmlspecialchars($linea['ejercicio']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($linea['grupo_muscular']) ?></div>
                            <div class="mt-1">
                                <span class="badge bg-dark"><?= (int) $linea['series'] ?> series</span>
                                <span class="badge bg-secondary">
                                    <?php
                                    echo htmlspecialchars($linea['repeticiones']);
                                    if (preg_match('/^[0-9-]+$/', $linea['repeticiones'])) {
                                        echo ' reps';
                                    }
                                    ?>
                                </span>
                            </div>
                            <?php if ($linea['notas'] != ''): ?>
                                <div class="small mt-1"><?= htmlspecialchars($linea['notas']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
