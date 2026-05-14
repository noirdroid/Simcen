<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Estado'), ['action' => 'edit', $estado->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Estado'), ['action' => 'delete', $estado->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $estado->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Estados'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Estado'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Solicitudes'), ['controller' => 'Solicitudes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Solicitude'), ['controller' => 'Solicitudes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="estados view large-9 medium-8 columns content">
    <h3><?= h($estado->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Tipo Estado') ?></th>
            <td><?= h($estado->tipo_estado) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($estado->id) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Solicitudes') ?></h4>
        <?php if (!empty($estado->solicitudes)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Fecha Envio') ?></th>
                <th scope="col"><?= __('Fecha Impresion') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Formato Id') ?></th>
                <th scope="col"><?= __('Estado Id') ?></th>
                <th scope="col"><?= __('Especialidade Id') ?></th>
                <th scope="col"><?= __('Impresora Id') ?></th>
                <th scope="col"><?= __('Nombre Fichero') ?></th>
                <th scope="col"><?= __('Cantidad Paginas') ?></th>
                <th scope="col"><?= __('Cantidad Copias') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($estado->solicitudes as $solicitudes): ?>
            <tr>
                <td><?= h($solicitudes->id) ?></td>
                <td><?= h($solicitudes->fecha_envio) ?></td>
                <td><?= h($solicitudes->fecha_impresion) ?></td>
                <td><?= h($solicitudes->user_id) ?></td>
                <td><?= h($solicitudes->formato_id) ?></td>
                <td><?= h($solicitudes->estado_id) ?></td>
                <td><?= h($solicitudes->especialidade_id) ?></td>
                <td><?= h($solicitudes->impresora_id) ?></td>
                <td><?= h($solicitudes->nombre_fichero) ?></td>
                <td><?= h($solicitudes->cantidad_paginas) ?></td>
                <td><?= h($solicitudes->cantidad_copias) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Solicitudes', 'action' => 'view', $solicitudes->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Solicitudes', 'action' => 'edit', $solicitudes->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Solicitudes', 'action' => 'delete', $solicitudes->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $solicitudes->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
