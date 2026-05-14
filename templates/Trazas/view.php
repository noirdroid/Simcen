<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Traza'), ['action' => 'edit', $traza->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Traza'), ['action' => 'delete', $traza->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $traza->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Trazas'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Traza'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Acciones'), ['controller' => 'Acciones', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Accione'), ['controller' => 'Acciones', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="trazas view large-9 medium-8 columns content">
    <h3><?= h($traza->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $traza->has('user') ? $this->Html->link($traza->user->id, ['controller' => 'Users', 'action' => 'view', $traza->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Accione') ?></th>
            <td><?= $traza->has('accione') ? $this->Html->link($traza->accione->id, ['controller' => 'Acciones', 'action' => 'view', $traza->accione->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tabla') ?></th>
            <td><?= h($traza->Tabla) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('IdObjeto') ?></th>
            <td><?= h($traza->idObjeto) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Ip') ?></th>
            <td><?= h($traza->ip) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($traza->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Fecha') ?></th>
            <td><?= h($traza->Fecha) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Activo') ?></th>
            <td><?= $traza->activo ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
