<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Vrepsolrechazada'), ['action' => 'edit', $vrepsolrechazada->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Vrepsolrechazada'), ['action' => 'delete', $vrepsolrechazada->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepsolrechazada->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Vrepsolrechazadas'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Vrepsolrechazada'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="vrepsolrechazadas view large-9 medium-8 columns content">
    <h3><?= h($vrepsolrechazada->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre Fichero') ?></th>
            <td><?= h($vrepsolrechazada->nombre_fichero) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Especialidad') ?></th>
            <td><?= h($vrepsolrechazada->especialidad) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Usuario') ?></th>
            <td><?= h($vrepsolrechazada->usuario) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($vrepsolrechazada->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Cantidad Copias') ?></th>
            <td><?= $this->Number->format($vrepsolrechazada->cantidad_copias) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Fecha Envio') ?></th>
            <td><?= h($vrepsolrechazada->fecha_envio) ?></td>
        </tr>
    </table>
</div>
