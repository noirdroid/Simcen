<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Especialidade $especialidade
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Especialidade'), ['action' => 'edit', $especialidade->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Especialidade'), ['action' => 'delete', $especialidade->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $especialidade->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Especialidades'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Especialidade'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="especialidades view content">
            <h3><?= h($especialidade->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Tipo Papel') ?></th>
                    <td><?= h($especialidade->tipo_papel) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($especialidade->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Solicitudes') ?></h4>
                <?php if (!empty($especialidade->solicitudes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Fecha Envio') ?></th>
                            <th><?= __('Fecha Impresion') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Formato Id') ?></th>
                            <th><?= __('Estado Id') ?></th>
                            <th><?= __('Especialidade Id') ?></th>
                            <th><?= __('Impresora Id') ?></th>
                            <th><?= __('Nombre Fichero') ?></th>
                            <th><?= __('Cantidad Paginas') ?></th>
                            <th><?= __('Cantidad Copias') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($especialidade->solicitudes as $solicitudes) : ?>
                        <tr>
                            <td><?= h($solicitudes->id) ?></td>
                            <td><?= h($solicitudes->fecha_envio) ?></td>
                            <td><?= h($solicitudes->fecha_impresion) ?></td>
                            <td><?= h($solicitudes->user_id) ?></td>
                            <td><?= h($solicitudes->formato_id) ?></td>
                            <td><?= h($solicitudes->estado_id) ?></td>
                            <td><?= h($solicitudes->especialidade_id) ?></td>
                            <td><?= h($solicitudes->impresora_id) ?></td>
                            <td><?= h($solicitudes->nombre_fichero) ?></td>
                            <td><?= h($solicitudes->cantidad_paginas) ?></td>
                            <td><?= h($solicitudes->cantidad_copias) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Solicitudes', 'action' => 'view', $solicitudes->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Solicitudes', 'action' => 'edit', $solicitudes->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Solicitudes', 'action' => 'delete', $solicitudes->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $solicitudes->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Users') ?></h4>
                <?php if (!empty($especialidade->users)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Nombre') ?></th>
                            <th><?= __('Area Id') ?></th>
                            <th><?= __('Especialidade Id') ?></th>
                            <th><?= __('Role Id') ?></th>
                            <th><?= __('Password') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($especialidade->users as $users) : ?>
                        <tr>
                            <td><?= h($users->id) ?></td>
                            <td><?= h($users->nombre) ?></td>
                            <td><?= h($users->area_id) ?></td>
                            <td><?= h($users->especialidade_id) ?></td>
                            <td><?= h($users->role_id) ?></td>
                            <td><?= h($users->password) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Users', 'action' => 'view', $users->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Users', 'action' => 'edit', $users->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Users', 'action' => 'delete', $users->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $users->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
