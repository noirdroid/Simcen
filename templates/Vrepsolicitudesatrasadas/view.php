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
            <?= $this->Html->link(__('Edit Vrepsolicitudesatrasada'), ['action' => 'edit', $vrepsolicitudesatrasada->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Vrepsolicitudesatrasada'), ['action' => 'delete', $vrepsolicitudesatrasada->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $vrepsolicitudesatrasada->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Vrepsolicitudesatrasadas'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Vrepsolicitudesatrasada'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="vrepsolicitudesatrasadas view content">
            <h3><?= h($vrepsolicitudesatrasada->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre Fichero') ?></th>
                    <td><?= h($vrepsolicitudesatrasada->nombre_fichero) ?></td>
                </tr>
                <tr>
                    <th><?= __('especialidad') ?></th>
                    <td><?= h($vrepsolicitudesatrasada->especialidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Usuario') ?></th>
                    <td><?= h($vrepsolicitudesatrasada->usuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($vrepsolicitudesatrasada->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cantidad Copias') ?></th>
                    <td><?= $this->Number->format($vrepsolicitudesatrasada->cantidad_copias) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Envio') ?></th>
                    <td><?= h($vrepsolicitudesatrasada->fecha_envio) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
