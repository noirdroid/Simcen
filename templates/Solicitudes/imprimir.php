<section class="simcen-hero">
    <div class="simcen-kicker">Control de calidad</div>
    <h2 style="margin-top:8px;">Autorizar impresión de la solicitud #<?= h($solicitude->id) ?></h2>
    <p>Revise el documento y seleccione la impresora para liberar el trabajo al dispositivo físico.</p>
</section>

<article class="simcen-form-card">
    <div class="simcen-form-grid" style="margin-bottom:18px;">
        <div><label>Proyecto</label><div><?= $solicitude->proyecto ? h($solicitude->proyecto->nombre) : '' ?></div></div>
        <div><label>Formato</label><div><?= $solicitude->formato ? h($solicitude->formato->nombre_formato) : '' ?></div></div>
        <div>
            <label>Archivo</label>
            <div><?= h(basename($solicitude->nombre_fichero)) ?></div>
            <div style="margin-top:8px;">
                <a class="btn btn-simcen" target="_blank" href="<?= $this->Url->build(['action' => 'abrir', $solicitude->id]) ?>">Abrir documento</a>
            </div>
        </div>
        <div><label>Clasificación</label><div><?= $solicitude->clasificacione ? h($solicitude->clasificacione->nombre) : '' ?></div></div>
    </div>

    <?= $this->Form->create($solicitude) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Impresora o plotter</label>
            <?= $this->Form->control('impresora_id', ['label' => false, 'class' => 'form-control', 'options' => $printerOptions, 'empty' => 'Seleccione']) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Liberar a impresión</button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index', 1]) ?>">Cancelar</a>
    </div>
    <?= $this->Form->end() ?>
</article>
