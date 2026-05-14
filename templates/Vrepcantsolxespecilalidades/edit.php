<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Vrepcantsolxespecilalidade $vrepcantsolxespecilalidade
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $vrepcantsolxespecilalidade->id],
                ['confirm' => __('Está seguro que desea borrar # {0}?', $vrepcantsolxespecilalidade->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Vrepcantsolxespecilalidades'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="vrepcantsolxespecilalidades form content">
            <?= $this->Form->create($vrepcantsolxespecilalidade) ?>
            <fieldset>
                <legend><?= __('Edit Vrepcantsolxespecilalidade') ?></legend>
                <?php
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('cant_total');
                    echo $this->Form->control('cant_cola');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
