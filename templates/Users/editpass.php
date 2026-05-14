<section class="simcen-hero">
    <div class="simcen-kicker">Seguridad de acceso</div>
    <h2 style="margin-top:8px;">Actualizar contrasena inicial</h2>
    <p>Debe cambiar la contrasena temporal para completar el acceso al sistema.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($user) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Nueva contrasena</label>
            <?= $this->Form->control('npassword', ['label' => false, 'class' => 'form-control', 'type' => 'password']) ?>
        </div>
        <div>
            <label>Confirmar contrasena</label>
            <?= $this->Form->control('confirm_password', ['label' => false, 'class' => 'form-control', 'type' => 'password']) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Guardar contrasena</button>
    </div>
    <?= $this->Form->end() ?>
</article>
