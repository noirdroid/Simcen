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
                ['action' => 'delete', $vrepcantsolxformato->id],
                ['confirm' => __('Está seguro que quiere eliminar # {0}?', $vrepcantsolxformato->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Vrepcantsolxformatos'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="vrepcantsolxformatos form large-9 medium-8 columns content">
    <?= $this->Form->create($vrepcantsolxformato) ?>
    <fieldset>
        <legend><?= __('Edit Vrepcantsolxformato') ?></legend>
        <?php
            echo $this->Form->control('nombre_formato');
            echo $this->Form->control('cant');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
