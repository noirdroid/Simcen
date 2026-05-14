<section class="simcen-hero">
    <div class="simcen-kicker">Perfil de usuario</div>
    <h2 style="margin-top:8px;">Cambiar mi contrasena</h2>
    <p>Actualice su credencial para mantener la seguridad operativa del repositorio y del flujo de impresion.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($user) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Contrasena actual</label>
            <?= $this->Form->control('vieja', ['label' => false, 'class' => 'form-control', 'type' => 'password']) ?>
        </div>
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
        <button type="submit" class="btn btn-simcen">Actualizar contrasena</button>
    </div>
    <?= $this->Form->end() ?>
</article>
