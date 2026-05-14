<section class="simcen-hero">
    <div class="simcen-kicker">Operacion</div>
    <h2 style="margin-top:8px;">Editar elemento del checklist</h2>
    <p>Actualice el punto de control de calidad para el proceso de impresion.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($motivosrechazo) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Descripcion</label>
            <?= $this->Form->control('nombre', [
                'label' => false,
                'class' => 'form-control',
            ]) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Guardar cambios</button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index']) ?>">Cancelar</a>
    </div>
    <?= $this->Form->end() ?>
</article>
