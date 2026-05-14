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
                ['action' => 'delete', $vrepcumplimientosproyecto->id],
                ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcumplimientosproyecto->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Vrepcumplimientosproyectos'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="vrepcumplimientosproyectos form large-9 medium-8 columns content">
    <?= $this->Form->create($vrepcumplimientosproyecto) ?>
    <fieldset>
        <legend><?= __('Edit Vrepcumplimientosproyecto') ?></legend>
        <?php
            echo $this->Form->control('nombre');
            echo $this->Form->control('presupuesto');
            echo $this->Form->control('costo');
            echo $this->Form->control('porciento');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
