<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Vrepsolrechazadas'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="vrepsolrechazadas form large-9 medium-8 columns content">
    <?= $this->Form->create($vrepsolrechazada) ?>
    <fieldset>
        <legend><?= __('Add Vrepsolrechazada') ?></legend>
        <?php
            echo $this->Form->control('fecha_envio');
            echo $this->Form->control('nombre_fichero');
            echo $this->Form->control('cantidad_copias');
            echo $this->Form->control('especialidad');
            echo $this->Form->control('usuario');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
