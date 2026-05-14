<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Mese'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Presupuestos'), ['controller' => 'Presupuestos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Presupuesto'), ['controller' => 'Presupuestos', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="meses index large-9 medium-8 columns content">
    <h3><?= __('Meses') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('descripcion') ?></th>
                <th scope="col"><?= $this->Paginator->sort('anno') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($meses as $mese): ?>
            <tr>
                <td><?= $this->Number->format($mese->id) ?></td>
                <td><?= h($mese->descripcion) ?></td>
                <td><?= $this->Number->format($mese->anno) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $mese->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $mese->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $mese->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $mese->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>


