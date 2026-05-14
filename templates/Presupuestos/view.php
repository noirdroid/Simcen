<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Presupuesto'), ['action' => 'edit', $presupuesto->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Presupuesto'), ['action' => 'delete', $presupuesto->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $presupuesto->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Presupuestos'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Presupuesto'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Areas'), ['controller' => 'Areas', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Area'), ['controller' => 'Areas', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Proyectos'), ['controller' => 'Proyectos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Proyecto'), ['controller' => 'Proyectos', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Meses'), ['controller' => 'Meses', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Mese'), ['controller' => 'Meses', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="presupuestos view large-9 medium-8 columns content">
    <h3><?= h($presupuesto->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Área') ?></th>
            <td><?= $presupuesto->has('area') ? $this->Html->link($presupuesto->area->nombre_area, ['controller' => 'Areas', 'action' => 'view', $presupuesto->area->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Proyecto') ?></th>
            <td><?= $presupuesto->has('proyecto') ? $this->Html->link($presupuesto->proyecto->id, ['controller' => 'Proyectos', 'action' => 'view', $presupuesto->proyecto->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Mes') ?></th>
            <td><?= $presupuesto->has('mese') ? $this->Html->link($presupuesto->mese->id, ['controller' => 'Meses', 'action' => 'view', $presupuesto->mese->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($presupuesto->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Valor(CUP)') ?></th>
            <td><?= $this->Number->format($presupuesto->valor) ?></td>
        </tr>
    </table>
</div>
