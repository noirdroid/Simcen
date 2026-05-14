<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Tipousuario'), ['action' => 'edit', $tipousuario->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Tipousuario'), ['action' => 'delete', $tipousuario->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $tipousuario->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Tipousuarios'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Tipousuario'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Clasificaciones'), ['controller' => 'Clasificaciones', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Clasificacione'), ['controller' => 'Clasificaciones', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="tipousuarios view large-9 medium-8 columns content">
    <h3><?= h($tipousuario->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre') ?></th>
            <td><?= h($tipousuario->nombre) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($tipousuario->id) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Users') ?></h4>
        <?php if (!empty($tipousuario->users)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Username') ?></th>
                <th scope="col"><?= __('Nombre') ?></th>
                <th scope="col"><?= __('Area Id') ?></th>
                <th scope="col"><?= __('Especialidade Id') ?></th>
                <th scope="col"><?= __('Role Id') ?></th>
                <th scope="col"><?= __('Password') ?></th>
                <th scope="col"><?= __('Activo') ?></th>
                <th scope="col"><?= __('Tipousuario Id') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($tipousuario->users as $users): ?>
            <tr>
                <td><?= h($users->id) ?></td>
                <td><?= h($users->username) ?></td>
                <td><?= h($users->nombre) ?></td>
                <td><?= h($users->area_id) ?></td>
                <td><?= h($users->especialidade_id) ?></td>
                <td><?= h($users->role_id) ?></td>
                <td><?= h($users->password) ?></td>
                <td><?= h($users->activo) ?></td>
                <td><?= h($users->tipousuario_id) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Users', 'action' => 'view', $users->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Users', 'action' => 'edit', $users->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Users', 'action' => 'delete', $users->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $users->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Clasificaciones') ?></h4>
        <?php if (!empty($tipousuario->clasificaciones)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Nombre') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($tipousuario->clasificaciones as $clasificaciones): ?>
            <tr>
                <td><?= h($clasificaciones->id) ?></td>
                <td><?= h($clasificaciones->nombre) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Clasificaciones', 'action' => 'view', $clasificaciones->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Clasificaciones', 'action' => 'edit', $clasificaciones->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Clasificaciones', 'action' => 'delete', $clasificaciones->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $clasificaciones->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
