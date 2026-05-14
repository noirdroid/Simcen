<section class="simcen-hero">
    <div class="simcen-kicker">Rechazo controlado</div>
    <h2 style="margin-top:8px;">Rechazar solicitud #<?= h($solicitude->id) ?></h2>
    <p>Seleccione un motivo para mantener trazabilidad, estadísticas nominales y retroalimentación inmediata al usuario solicitante.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($solicitude) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Documento</label>
            <div><?= h(basename($solicitude->nombre_fichero)) ?></div>
        </div>
        <div>
            <label>Proyecto</label>
            <div><?= $solicitude->proyecto ? h($solicitude->proyecto->nombre) : '' ?></div>
        </div>
        <div>
            <label>Motivo de rechazo</label>
            <?= $this->Form->control('motivosrechazo_id', ['label' => false, 'class' => 'form-control', 'options' => $motivosrechazos, 'empty' => 'Seleccione']) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Registrar rechazo</button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index', 1]) ?>">Volver</a>
    </div>
    <?= $this->Form->end() ?>
</article>
