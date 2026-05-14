<section class="simcen-hero">
    <div class="simcen-kicker">Reportes</div>
    <h2 style="margin-top:8px;">Reporte de solicitudes rechazadas</h2>
    <p>Control de rechazos con causa registrada para trazabilidad y analisis operativo.</p>
</section>

<article class="simcen-table-card">
    <div class="simcen-table-header">
        <h3>Solicitudes rechazadas</h3>
        <div>
            <a href="/simcen/vrepsolrechazadas/pdf" class="btn btn-simcen" title="Exportar a PDF">
                <i class="fa fa-file-pdf-o"></i>
            </a>
            <a href="/simcen/parametros/edit/3" class="btn btn-default" title="Cambiar parametros de busqueda">
                <i class="glyphicon glyphicon-eye-open"></i>
            </a>
        </div>
    </div>

    <?php if (empty($vrepsolrechazadas->toArray())): ?>
        <div class="simcen-empty">No existen solicitudes rechazadas en el periodo seleccionado.</div>
    <?php else: ?>
        <table class="table table-striped table-bordered table-hover simcen-report-table simcen-table-fit">
            <thead>
            <tr>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Fichero</th>
                <th>Copias</th>
                <th>Especialidad</th>
                <th>Motivo rechazo</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($vrepsolrechazadas as $vrepsolrechazada): ?>
                <tr>
                    <td><?= h($vrepsolrechazada->usuario) ?></td>
                    <td><?= $this->FF($vrepsolrechazada->fecha_envio) ?></td>
                    <td><?= h($vrepsolrechazada->nombre_fichero) ?></td>
                    <td><?= $this->Number->format($vrepsolrechazada->cantidad_copias) ?></td>
                    <td><?= h($vrepsolrechazada->especialidad) ?></td>
                    <td><?= h($vrepsolrechazada->motivo_rechazo ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</article>
