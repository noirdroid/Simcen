<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Vrepcantsolxformato'), ['action' => 'edit', $vrepcantsolxformato->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Vrepcantsolxformato'), ['action' => 'delete', $vrepcantsolxformato->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcantsolxformato->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Vrepcantsolxformatos'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Vrepcantsolxformato'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="vrepcantsolxformatos view large-9 medium-8 columns content">
    <h3><?= h($vrepcantsolxformato->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre Formato') ?></th>
            <td><?= h($vrepcantsolxformato->nombre_formato) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($vrepcantsolxformato->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Cant') ?></th>
            <td><?= $this->Number->format($vrepcantsolxformato->cant) ?></td>
        </tr>
    </table>
</div>
