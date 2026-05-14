<section class="simcen-hero">
    <div class="simcen-kicker">Ficha documental</div>
    <h2 style="margin-top:8px;">Solicitud #<?= h($solicitude->id) ?></h2>
    <p>Resumen completo de trazabilidad, metadatos, seguridad y destino de impresión.</p>
</section>

<article class="simcen-table-card">
    <table class="simcen-table">
        <tbody>
        <tr><th>Usuario</th><td><?= h($solicitude->user->nombre) ?></td></tr>
        <tr><th>Proyecto</th><td><?= $solicitude->proyecto ? h($solicitude->proyecto->nombre) : '' ?></td></tr>
        <tr>
            <th>Archivo seguro</th>
            <td>
                <?= h($solicitude->nombre_fichero) ?>
                <br>
                <a class="btn btn-simcen" style="margin-top:8px;" target="_blank" href="<?= $this->Url->build(['action' => 'abrir', $solicitude->id]) ?>">Abrir documento</a>
            </td>
        </tr>
        <tr><th>Formato</th><td><?= $solicitude->formato ? h($solicitude->formato->nombre_formato) : '' ?></td></tr>
        <tr><th>Clasificación</th><td><?= $solicitude->clasificacione ? h($solicitude->clasificacione->nombre) : '' ?></td></tr>
        <tr><th>Páginas</th><td><?= h($solicitude->cantidad_paginas) ?></td></tr>
        <tr><th>Copias</th><td><?= h($solicitude->cantidad_copias) ?></td></tr>
        <tr><th>Estado</th><td><?= $solicitude->estado ? h($solicitude->estado->tipo_estado) : '' ?></td></tr>
        <tr><th>Fecha envío</th><td><?= $this->FF($solicitude->fecha_envio) ?></td></tr>
        <tr><th>Fecha decisión</th><td><?= $this->FF($solicitude->fecha_decision) ?></td></tr>
        <tr><th>Impresora</th><td><?= $solicitude->impresora ? h($solicitude->impresora->nombre_impresora) : 'No asignada' ?></td></tr>
        <tr><th>Motivo de rechazo</th><td><?= $solicitude->motivosrechazo ? h($solicitude->motivosrechazo->nombre) : 'No aplica' ?></td></tr>
        </tbody>
    </table>
    <div class="simcen-actions">
        <a class="btn btn-simcen" href="<?= $this->Url->build(['action' => 'index', 1]) ?>">Volver</a>
    </div>
</article>
