<section class="simcen-hero">
    <div class="simcen-kicker">Operacion</div>
    <h2 style="margin-top:8px;">Nuevo elemento del checklist</h2>
    <p>Cree un nuevo punto de control de calidad para el flujo de impresion.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($motivosrechazo) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Descripcion</label>
            <?= $this->Form->control('nombre', [
                'label' => false,
                'class' => 'form-control',
                'placeholder' => 'Ejemplo: Verificar escala y margenes',
            ]) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Guardar</button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index']) ?>">Cancelar</a>
    </div>
    <?= $this->Form->end() ?>
</article>
