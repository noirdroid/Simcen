<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Accione'), ['action' => 'edit', $accione->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Accione'), ['action' => 'delete', $accione->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $accione->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Acciones'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Accione'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Trazas'), ['controller' => 'Trazas', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Traza'), ['controller' => 'Trazas', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="acciones view large-9 medium-8 columns content">
    <h3><?= h($accione->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Descripcion') ?></th>
            <td><?= h($accione->Descripcion) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($accione->id) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Trazas') ?></h4>
        <?php if (!empty($accione->trazas)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Accione Id') ?></th>
                <th scope="col"><?= __('Tabla') ?></th>
                <th scope="col"><?= __('Fecha') ?></th>
                <th scope="col"><?= __('IdObjeto') ?></th>
                <th scope="col"><?= __('Activo') ?></th>
                <th scope="col"><?= __('Ip') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($accione->trazas as $trazas): ?>
            <tr>
                <td><?= h($trazas->id) ?></td>
                <td><?= h($trazas->user_id) ?></td>
                <td><?= h($trazas->accione_id) ?></td>
                <td><?= h($trazas->Tabla) ?></td>
                <td><?= h($trazas->Fecha) ?></td>
                <td><?= h($trazas->idObjeto) ?></td>
                <td><?= h($trazas->activo) ?></td>
                <td><?= h($trazas->ip) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Trazas', 'action' => 'view', $trazas->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Trazas', 'action' => 'edit', $trazas->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Trazas', 'action' => 'delete', $trazas->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $trazas->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
