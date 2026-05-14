<?php $isEdit = !empty($user->id); ?>
<section class="simcen-hero">
    <div class="simcen-kicker">Seguridad Triple A</div>
    <h2 style="margin-top:8px;"><?= $isEdit ? 'Actualizar usuario' : 'Registrar usuario' ?></h2>
    <p>Las nuevas cuentas se crean activas y con contrasena temporal controlada para forzar cambio en el primer acceso.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($user) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Usuario</label>
            <?= $this->Form->control('username', ['label' => false, 'class' => 'form-control']) ?>
        </div>
        <div>
            <label>Nombre completo</label>
            <?= $this->Form->control('nombre', ['label' => false, 'class' => 'form-control']) ?>
        </div>
        <div>
            <label>Area</label>
            <?= $this->Form->control('area_id', ['label' => false, 'class' => 'form-control', 'options' => $areas, 'empty' => 'Seleccione']) ?>
        </div>
        <div>
            <label>Especialidad</label>
            <?= $this->Form->control('especialidade_id', ['label' => false, 'class' => 'form-control', 'options' => $especialidades, 'empty' => 'Seleccione']) ?>
        </div>
        <div>
            <label>Nivel de acceso documental</label>
            <?= $this->Form->control('tipousuario_id', ['label' => false, 'class' => 'form-control', 'options' => $tipousuarios]) ?>
        </div>
        <div>
            <label>Rol de plataforma</label>
            <?= $this->Form->control('role_id', ['label' => false, 'class' => 'form-control', 'options' => $roles, 'empty' => 'Seleccione']) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button class="btn btn-simcen" type="submit"><?= $isEdit ? 'Guardar cambios' : 'Crear usuario' ?></button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index']) ?>">Cancelar</a>
    </div>
    <?= $this->Form->end() ?>
</article>
