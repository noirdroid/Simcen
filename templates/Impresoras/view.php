<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Impresora'), ['action' => 'edit', $impresora->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Impresora'), ['action' => 'delete', $impresora->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $impresora->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Impresoras'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Impresora'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Tipoimpresoras'), ['controller' => 'Tipoimpresoras', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Tipoimpresora'), ['controller' => 'Tipoimpresoras', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Marcas'), ['controller' => 'Marcas', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Marca'), ['controller' => 'Marcas', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Solicitudes'), ['controller' => 'Solicitudes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Solicitude'), ['controller' => 'Solicitudes', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Formatos'), ['controller' => 'Formatos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Formato'), ['controller' => 'Formatos', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="impresoras view large-9 medium-8 columns content">
    <h3><?= h($impresora->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre Impresora') ?></th>
            <td><?= h($impresora->nombre_impresora) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tipoimpresora') ?></th>
            <td><?= $impresora->has('tipoimpresora') ? $this->Html->link($impresora->tipoimpresora->id, ['controller' => 'Tipoimpresoras', 'action' => 'view', $impresora->tipoimpresora->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Marca') ?></th>
            <td><?= $impresora->has('marca') ? $this->Html->link($impresora->marca->id, ['controller' => 'Marcas', 'action' => 'view', $impresora->marca->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($impresora->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Funcionamiento') ?></th>
            <td><?= $impresora->funcionamiento ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Solicitudes') ?></h4>
        <?php if (!empty($impresora->solicitudes)): ?>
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
            <?php foreach ($impresora->solicitudes as $solicitudes): ?>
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
    <div class="related">
        <h4><?= __('Related Formatos') ?></h4>
        <?php if (!empty($impresora->formatos)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Nombre Formato') ?></th>
                <th scope="col"><?= __('Tamano Formato') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($impresora->formatos as $formatos): ?>
            <tr>
                <td><?= h($formatos->id) ?></td>
                <td><?= h($formatos->nombre_formato) ?></td>
                <td><?= h($formatos->tamano_formato) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Formatos', 'action' => 'view', $formatos->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Formatos', 'action' => 'edit', $formatos->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Formatos', 'action' => 'delete', $formatos->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $formatos->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
