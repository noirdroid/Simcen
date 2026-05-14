<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Vrepcantimpresionesximpresoras'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="vrepcantimpresionesximpresoras form large-9 medium-8 columns content">
    <?= $this->Form->create($vrepcantimpresionesximpresora) ?>
    <fieldset>
        <legend><?= __('Add Vrepcantimpresionesximpresora') ?></legend>
        <?php
            echo $this->Form->control('nombre_impresora');
            echo $this->Form->control('cant');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
