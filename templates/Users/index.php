<?php
$areas = $areas ?? [];
$especialidades = $especialidades ?? [];
$roles = $roles ?? [];
$data = $data ?? [];
?>
<section class="simcen-hero">
    <div class="simcen-kicker">Seguridad Triple A</div>
    <h2 style="margin-top:8px;">Gestion de usuarios</h2>
    <p>Administre cuentas, roles, activacion y restablecimiento de credenciales.</p>
    <div class="simcen-actions">
        <a class="btn btn-simcen" href="<?= $this->Url->build(['action' => 'add']) ?>">Crear usuario</a>
    </div>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create(null, ['type' => 'post']) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Desde</label>
            <?= $this->Form->control('desde', [
                'type' => 'date',
                'label' => false,
                'class' => 'form-control',
                'required' => false,
                'value' => $data['desde'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Hasta</label>
            <?= $this->Form->control('hasta', [
                'type' => 'date',
                'label' => false,
                'class' => 'form-control',
                'required' => false,
                'value' => $data['hasta'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Nombre</label>
            <?= $this->Form->control('nombre', [
                'label' => false,
                'class' => 'form-control',
                'required' => false,
                'value' => $data['nombre'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Usuario</label>
            <?= $this->Form->control('username', [
                'label' => false,
                'class' => 'form-control',
                'required' => false,
                'value' => $data['username'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Especialidad</label>
            <?= $this->Form->control('especialidade_id', [
                'label' => false,
                'class' => 'form-control',
                'options' => $especialidades,
                'empty' => 'Todas',
                'required' => false,
                'value' => $data['especialidade_id'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Area</label>
            <?= $this->Form->control('area_id', [
                'label' => false,
                'class' => 'form-control',
                'options' => $areas,
                'empty' => 'Todas',
                'required' => false,
                'value' => $data['area_id'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Rol</label>
            <?= $this->Form->control('role_id', [
                'label' => false,
                'class' => 'form-control',
                'options' => $roles,
                'empty' => 'Todos',
                'required' => false,
                'value' => $data['role_id'] ?? null,
            ]) ?>
        </div>
        <div>
            <label>Activo</label>
            <?= $this->Form->control('activo', [
                'label' => false,
                'class' => 'form-control',
                'options' => ['1' => 'Si', '0' => 'No'],
                'empty' => 'Todos',
                'required' => false,
                'value' => isset($data['activo']) ? (string)$data['activo'] : null,
            ]) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Buscar</button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index']) ?>">Limpiar</a>
    </div>
    <?= $this->Form->end() ?>
</article>

<article class="simcen-table-card" style="margin-top:16px;">
    <table class="simcen-table">
        <thead>
        <tr>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Area</th>
            <th>Especialidad</th>
            <th>Nivel</th>
            <th>Rol</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= h($user->nombre) ?></td>
                <td><?= h($user->username) ?></td>
                <td><?= $user->area ? h($user->area->nombre_area) : '' ?></td>
                <td><?= $user->especialidade ? h($user->especialidade->nombre) : '' ?></td>
                <td><?= $user->tipousuario ? h($user->tipousuario->nombre) : '' ?></td>
                <td><?= $user->role ? h($user->role->descripcion) : '' ?></td>
                <td><?= $user->activo ? 'SI' : 'NO' ?></td>
                <td class="actions">
                    <?php if ((int)$user->id !== (int)$authUser['id']): ?>
                        <?= $this->Html->link('Editar', ['action' => 'edit', $user->id], ['class' => 'simcen-link']) ?>
                        · <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $user->id], ['confirm' => 'Confirma eliminar este usuario?', 'class' => 'simcen-link']) ?>
                        · <?= $this->Html->link($user->activo ? 'Desactivar' : 'Activar', ['action' => $user->activo ? 'desactivar' : 'activar', $user->id], ['class' => 'simcen-link']) ?>
                        · <?= $this->Form->postLink('Reset', ['action' => 'resetpw', $user->id], ['confirm' => 'Confirma restablecer la contrasena?', 'class' => 'simcen-link']) ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</article>
