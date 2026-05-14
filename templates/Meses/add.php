<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Meses'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Presupuestos'), ['controller' => 'Presupuestos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Presupuesto'), ['controller' => 'Presupuestos', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="meses form large-9 medium-8 columns content">
    <?= $this->Form->create($mese) ?>
    <fieldset>
        <legend><?= __('Add Mese') ?></legend>
        <?php
            echo $this->Form->control('descripcion');
            echo $this->Form->control('anno');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
