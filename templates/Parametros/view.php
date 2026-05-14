<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Parametro'), ['action' => 'edit', $parametro->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Parametro'), ['action' => 'delete', $parametro->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $parametro->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Parametros'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Parametro'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="parametros view large-9 medium-8 columns content">
    <h3><?= h($parametro->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($parametro->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Desde') ?></th>
            <td><?= h($parametro->desde) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Hasta') ?></th>
            <td><?= h($parametro->hasta) ?></td>
        </tr>
    </table>
</div>
