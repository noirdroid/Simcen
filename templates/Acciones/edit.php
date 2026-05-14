<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $accione->id],
                ['confirm' => __('Esta seguro que quiere eliminar # {0}?', $accione->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Acciones'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Trazas'), ['controller' => 'Trazas', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Traza'), ['controller' => 'Trazas', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="acciones form large-9 medium-8 columns content">
    <?= $this->Form->create($accione) ?>
    <fieldset>
        <legend><?= __('Edit Accione') ?></legend>
        <?php
            echo $this->Form->control('Descripcion');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
