<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Vrepsolicitudesatrasada $vrepsolicitudesatrasada
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $vrepsolicitudesatrasada->id],
                ['confirm' => __('Está seguro que desea borrar # {0}?', $vrepsolicitudesatrasada->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Vrepsolicitudesatrasadas'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="vrepsolicitudesatrasadas form content">
            <?= $this->Form->create($vrepsolicitudesatrasada) ?>
            <fieldset>
                <legend><?= __('Edit Vrepsolicitudesatrasada') ?></legend>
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
    </div>
</div>
