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
                ['action' => 'delete', $vrepcumplimientosarea->id],
                ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcumplimientosarea->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Vrepcumplimientosareas'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="vrepcumplimientosareas form large-9 medium-8 columns content">
    <?= $this->Form->create($vrepcumplimientosarea) ?>
    <fieldset>
        <legend><?= __('Edit Vrepcumplimientosarea') ?></legend>
        <?php
            echo $this->Form->control('nombre_area');
            echo $this->Form->control('presupuesto');
            echo $this->Form->control('costo');
            echo $this->Form->control('porciento');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
