<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Vrepcantimpresionesximpresora'), ['action' => 'edit', $vrepcantimpresionesximpresora->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Vrepcantimpresionesximpresora'), ['action' => 'delete', $vrepcantimpresionesximpresora->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcantimpresionesximpresora->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Vrepcantimpresionesximpresoras'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Vrepcantimpresionesximpresora'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="vrepcantimpresionesximpresoras view large-9 medium-8 columns content">
    <h3><?= h($vrepcantimpresionesximpresora->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre Impresora') ?></th>
            <td><?= h($vrepcantimpresionesximpresora->nombre_impresora) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($vrepcantimpresionesximpresora->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Cant') ?></th>
            <td><?= $this->Number->format($vrepcantimpresionesximpresora->cant) ?></td>
        </tr>
    </table>
</div>
