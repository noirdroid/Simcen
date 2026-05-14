<section class="simcen-hero">
    <div class="simcen-kicker">Operacion</div>
    <h2 style="margin-top:8px;">Detalle del elemento del checklist</h2>
</section>

<article class="simcen-form-card">
    <div class="simcen-form-grid">
        <div>
            <label>ID</label>
            <div><?= (int)$motivosrechazo->id ?></div>
        </div>
        <div>
            <label>Descripcion</label>
            <div><?= h($motivosrechazo->nombre) ?></div>
        </div>
    </div>
    <div class="simcen-actions">
        <a class="btn btn-simcen" href="<?= $this->Url->build(['action' => 'edit', $motivosrechazo->id]) ?>">Editar</a>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index']) ?>">Volver</a>
    </div>
</article>
