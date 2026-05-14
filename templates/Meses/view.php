<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Mese'), ['action' => 'edit', $mese->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Mese'), ['action' => 'delete', $mese->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $mese->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Meses'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Mese'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Presupuestos'), ['controller' => 'Presupuestos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Presupuesto'), ['controller' => 'Presupuestos', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="meses view large-9 medium-8 columns content">
    <h3><?= h($mese->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Descripcion') ?></th>
            <td><?= h($mese->descripcion) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($mese->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Anno') ?></th>
            <td><?= $this->Number->format($mese->anno) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Presupuestos') ?></h4>
        <?php if (!empty($mese->presupuestos)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Area Id') ?></th>
                <th scope="col"><?= __('Proyecto Id') ?></th>
                <th scope="col"><?= __('Mese Id') ?></th>
                <th scope="col"><?= __('Valor') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($mese->presupuestos as $presupuestos): ?>
            <tr>
                <td><?= h($presupuestos->id) ?></td>
                <td><?= h($presupuestos->area_id) ?></td>
                <td><?= h($presupuestos->proyecto_id) ?></td>
                <td><?= h($presupuestos->mese_id) ?></td>
                <td><?= h($presupuestos->valor) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Presupuestos', 'action' => 'view', $presupuestos->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Presupuestos', 'action' => 'edit', $presupuestos->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Presupuestos', 'action' => 'delete', $presupuestos->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $presupuestos->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
