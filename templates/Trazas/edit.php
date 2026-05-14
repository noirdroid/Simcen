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
                ['action' => 'delete', $traza->id],
                ['confirm' => __('Está seguro que quiere eliminar # {0}?', $traza->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Trazas'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Acciones'), ['controller' => 'Acciones', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Accione'), ['controller' => 'Acciones', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="trazas form large-9 medium-8 columns content">
    <?= $this->Form->create($traza) ?>
    <fieldset>
        <legend><?= __('Edit Traza') ?></legend>
        <?php
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('accione_id', ['options' => $acciones]);
            echo $this->Form->control('Tabla');
            echo $this->Form->control('Fecha', ['empty' => true]);
            echo $this->Form->control('idObjeto');
            echo $this->Form->control('activo');
            echo $this->Form->control('ip');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
