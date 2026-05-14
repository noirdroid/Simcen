<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Marca'), ['action' => 'edit', $marca->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Marca'), ['action' => 'delete', $marca->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $marca->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Marcas'), ['action' => 'index']) ?> </li>

</nav>
<div class="marcas view large-9 medium-8 columns content">
    <h3><?= h($marca->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Nombre') ?></th>
            <td><?= h($marca->nombre) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($marca->id) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Impresoras') ?></h4>
        <?php if (!empty($marca->impresoras)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Nombre Impresora') ?></th>
                <th scope="col"><?= __('Tipoimpresora Id') ?></th>
                <th scope="col"><?= __('Funcionamiento') ?></th>
                <th scope="col"><?= __('Marca Id') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($marca->impresoras as $impresoras): ?>
            <tr>
                <td><?= h($impresoras->id) ?></td>
                <td><?= h($impresoras->nombre_impresora) ?></td>
                <td><?= h($impresoras->tipoimpresora_id) ?></td>
                <td><?= h($impresoras->funcionamiento) ?></td>
                <td><?= h($impresoras->marca_id) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Impresoras', 'action' => 'view', $impresoras->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Impresoras', 'action' => 'edit', $impresoras->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Impresoras', 'action' => 'delete', $impresoras->id], ['confirm' => __('Está seguro que quiere eliminar # {0}?', $impresoras->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
