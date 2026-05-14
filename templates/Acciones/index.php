<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Accione'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Trazas'), ['controller' => 'Trazas', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Traza'), ['controller' => 'Trazas', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="acciones index large-9 medium-8 columns content">
    <h3><?= __('Acciones') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('Descripcion') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($acciones as $accione): ?>
            <tr>
                <td><?= $this->Number->format($accione->id) ?></td>
                <td><?= h($accione->Descripcion) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $accione->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $accione->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $accione->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $accione->id)]) ?>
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


