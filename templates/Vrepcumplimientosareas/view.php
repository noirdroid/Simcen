<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Vrepcumplimientosarea'), ['action' => 'edit', $vrepcumplimientosarea->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Vrepcumplimientosarea'), ['action' => 'delete', $vrepcumplimientosarea->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcumplimientosarea->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Vrepcumplimientosareas'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Vrepcumplimientosarea'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="vrepcumplimientosareas view large-9 medium-8 columns content">
    <h3><?= h($vrepcumplimientosarea->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre Area') ?></th>
            <td><?= h($vrepcumplimientosarea->nombre_area) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosarea->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Presupuesto') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosarea->presupuesto) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Costo') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosarea->costo) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Porciento') ?></th>
            <td><?= $this->Number->format($vrepcumplimientosarea->porciento) ?></td>
        </tr>
    </table>
</div>
