<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Vrepcumplimientosproyecto'), ['action' => 'edit', $vrepcumplimientosproyecto->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Vrepcumplimientosproyecto'), ['action' => 'delete', $vrepcumplimientosproyecto->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcumplimientosproyecto->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Vrepcumplimientosproyectos'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Vrepcumplimientosproyecto'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="vrepcumplimientosproyectos view large-9 medium-8 columns content">
    <h3><?= h($vrepcumplimientosproyecto->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre') ?></th>
            <td><?= h($vrepcumplimientosproyecto->nombre) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosproyecto->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Presupuesto') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosproyecto->presupuesto) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Costo') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosproyecto->costo) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Porciento') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosproyecto->porciento) ?></td>
        </tr>
    </table>
</div>
